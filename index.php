<?php
/**
 * File: index.php
 * Peran: Controller dan View (Front-End Logic & UI)
 * Konsep PBO: Penggunaan Objek, Penerapan MVC sederhana.
 */
require_once 'Siswa.php';
require_once 'SiswaManager.php';

// Inisialisasi Service Manager (Hanya perlu satu objek ini)
$manager = new SiswaManager();
$message = '';
$editing_siswa = null; 

// --- CONTROLLER LOGIC: Menangani POST Request (Tambah & Update) ---

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Logika CREATE
    if (isset($_POST['action']) && $_POST['action'] == 'add') {
        $nisn = htmlspecialchars(trim($_POST['nisn']));
        $nama = htmlspecialchars(trim($_POST['nama']));
        $kelas = htmlspecialchars(trim($_POST['kelas']));

        // PBO: Membuat objek Siswa baru sebelum menambahkannya ke Manager
        $newSiswa = new Siswa($nisn, $nama, $kelas); 
        if ($manager->addSiswa($newSiswa)) {
            $message = '✅ Data siswa berhasil ditambahkan!';
        } else {
            $message = '❌ Gagal: NISN sudah terdaftar!';
        }
    }
    // Logika UPDATE
    elseif (isset($_POST['action']) && $_POST['action'] == 'update') {
        $nisn = htmlspecialchars(trim($_POST['nisn_edit']));
        $nama = htmlspecialchars(trim($_POST['nama_edit']));
        $kelas = htmlspecialchars(trim($_POST['kelas_edit']));

        if ($manager->updateSiswa($nisn, $nama, $kelas)) {
            $message = '✅ Data siswa dengan NISN ' . $nisn . ' berhasil diperbarui!';
        } else {
            $message = '❌ Gagal memperbarui data.';
        }
    }
    // Redirect setelah POST
    header('Location: ' . $_SERVER['PHP_SELF'] . '?msg=' . urlencode($message));
    exit();
}

// --- CONTROLLER LOGIC: Menangani GET Request (Hapus & Edit) ---

// Logika GET untuk DELETE
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['nisn'])) {
    if ($manager->deleteSiswa($_GET['nisn'])) {
        $message = '✅ Data siswa dengan NISN ' . $_GET['nisn'] . ' berhasil dihapus!';
    } else {
        $message = '❌ Gagal menghapus data.';
    }
    header('Location: ' . $_SERVER['PHP_SELF'] . '?msg=' . urlencode($message));
    exit();
}

// Logika GET untuk EDIT (Mengambil data siswa yang akan di edit)
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['nisn'])) {
    // PBO: Menggunakan metode findByNisn dari Manager untuk mendapatkan objek Siswa
    $editing_siswa = $manager->findByNisn($_GET['nisn']);
    if (!$editing_siswa) {
        $message = '❌ Data siswa tidak ditemukan.';
    }
}

// Menampilkan pesan dari redirect
if (isset($_GET['msg'])) {
    $message = urldecode($_GET['msg']);
}

// Ambil semua data siswa (Objek Siswa) untuk ditampilkan (READ)
$daftar_siswa = $manager->getAllSiswa();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Manajemen Data Siswa (PBO)</title>
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600&family=Poppins:wght@300;400;500;600&display=swap');

    body {
        margin: 0;
        padding: 0;
        background: #3b0303ff;
        color: #e8e8e8;
        font-family: 'Poppins', sans-serif;
    }

    .container {
        max-width: 850px;
        margin: 50px auto;
        padding: 30px;
        border-radius: 18px;
        background: rgba(20,20,20,0.6);
        backdrop-filter: blur(9px);
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 0 25px rgba(0,0,0,0.4);
    }

    h1 {
        text-align: center;
        font-family: 'Playfair Display', serif;
        font-size: 34px;
        color: #eadcdcff;
        letter-spacing: 1px;
        margin-bottom: 20px;
        text-shadow: 0 0 18px rgba(239, 11, 11, 0.25);
    }

    h2 {
        color: #e9e4dcff;
        font-weight: 500;
        margin-bottom: 10px;
        font-size: 19px;
    }

    form {
        background: rgba(145, 15, 15, 0.03);
        padding: 20px;
        border-radius: 14px;
        border: 1px solid rgba(232, 217, 217, 0.08);
        margin-bottom: 25px;
    }

    label {
        font-size: 14px;
        font-weight: 400;
        color: #e2d7ca;
    }

    input[type="text"] {
        width: 100%;
        padding: 12px;
        margin: 8px 0 14px;
        border-radius: 10px;
        border: 1px solid #541414ff;
        background: rgba(43, 3, 3, 0.06);
        color: #1d0202ff;
        transition: 0.2s;
        font-size: 14px;
    }

    input[type="text"]:focus {
        border-color: #e6e2d9ff;
        background: rgba(59, 23, 23, 0.1);
        outline: none;
    }

    button {
        width: 100%;
        padding: 12px;
        border-radius: 10px;
        border: none;
        background: linear-gradient(135deg, #8b1e2d, #5e0d18);
        color: white;
        font-weight: 600;
        letter-spacing: .5px;
        font-size: 15px;
        cursor: pointer;
        transition: 0.25s;
        box-shadow: 0 5px 12px rgba(139, 30, 45, 0.3);
    }

    button:hover {
        transform: translateY(-2px);
        background: linear-gradient(135deg, #a42436, #6a0f1f);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        border-radius: 10px;
        overflow: hidden;
        margin-top: 10px;
    }

    th {
        background: #1a1717;
        color: #e5c07b;
        padding: 12px;
        text-align: left;
        font-size: 14px;
        border-bottom: 1px solid #2a2222;
    }

    td {
        padding: 12px;
        font-size: 14px;
        border-bottom: 1px solid #242222;
        background: rgba(255,255,255,0.02);
    }

    tr:hover td {
        background: rgba(255,255,255,0.06);
        transition: .2s;
    }

    .action-link {
        padding: 6px 12px;
        text-decoration: none;
        border-radius: 8px;
        font-size: 13px;
        color: white;
    }

    .edit {
        background: #c89f5a;
    }

    .delete {
        background: #8b1e2d;
    }

    .edit:hover { background: #b89255; }
    .delete:hover { background: #a02134; }

    .message {
        padding: 10px;
        background: rgba(200,159,90,0.08);
        border-left: 4px solid #c89f5a;
        border-radius: 8px;
        margin-bottom: 20px;
        color: #e6d6b6;
        font-size: 14px;
    }
    </style>
</head>
<body>
<div class="container">
    <h1>Widia Student Management</h1>

    <?php if ($message): ?>
        <p class="message"><?= $message ?></p>
    <?php endif; ?>

    <h2>Tambah Siswa Baru</h2>
    <form method="POST">
        <input type="hidden" name="action" value="add">

        <label>NISN</label>
        <input type="text" name="nisn" placeholder="Contoh: 003">

        <label>Nama</label>
        <input type="text" name="nama" placeholder="Nama siswa">

        <label>Kelas</label>
        <input type="text" name="kelas" placeholder="Contoh: X RPL C">

        <button>Tambah Data</button>
    </form>

    <?php if ($editing_siswa): ?>
    <h2>Edit: <?= $editing_siswa->getNama() ?></h2>
    <form method="POST">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="nisn_edit" value="<?= $editing_siswa->getNisn() ?>">

        <label>NISN</label>
        <input type="text" value="<?= $editing_siswa->getNisn() ?>" disabled>

        <label>Nama</label>
        <input type="text" name="nama_edit" value="<?= $editing_siswa->getNama() ?>">

        <label>Kelas</label>
        <input type="text" name="kelas_edit" value="<?= $editing_siswa->getKelas() ?>">

        <button>Simpan Perubahan</button>
    </form>
    <?php endif; ?>

    <h2>Daftar Siswa</h2>
    <table>
        <tr>
            <th>No</th>
            <th>NISN</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Aksi</th>
        </tr>

        <?php if (empty($daftar_siswa)): ?>
            <tr><td colspan="5">Belum ada data siswa.</td></tr>
        <?php else: ?>
            <?php $no = 1; foreach ($daftar_siswa as $siswa): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $siswa->getNisn() ?></td>
                    <td><?= $siswa->getNama() ?></td>
                    <td><?= $siswa->getKelas() ?></td>
                    <td>
                        <a class="action-link edit" href="?action=edit&nisn=<?= $siswa->getNisn() ?>">Edit</a>
                        <a class="action-link delete" href="?action=delete&nisn=<?= $siswa->getNisn() ?>"
                           onclick="return confirm('Hapus data ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>

</div>

</body>
</html>








<?php
/**
 * File: SiswaManager.php
 * Peran: Service/Repository
 * Konsep PBO: Abstraksi, Class & Object.
 */
require_once 'Siswa.php';

class SiswaManager {
    // Kunci session yang digunakan
    private const SESSION_KEY = 'data_siswa';

    public function __construct() {
        // Memastikan session dimulai
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Inisialisasi session jika belum ada
        if (!isset($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = [];
            
            // Tambahkan 2 data awal sebagai Objek Siswa
            $this->addSiswa(new Siswa('001', 'Budi Santoso', 'X RPL A'));
            $this->addSiswa(new Siswa('002', 'Citra Dewi', 'X RPL B'));
        }
    }

    // === C (Create) ===
    public function addSiswa(Siswa $siswa): bool {
        if ($this->findByNisn($siswa->getNisn())) {
            return false; // NISN sudah ada, gagal
        }
        // Menyimpan data array hasil konversi objek Siswa ke session
        $_SESSION[self::SESSION_KEY][] = $siswa->toArray();
        return true;
    }

    // === R (Read All) ===
    public function getAllSiswa(): array {
        $siswa_objects = [];
        // Loop array session, lalu konversi kembali menjadi Objek Siswa
        foreach ($_SESSION[self::SESSION_KEY] as $data) {
            $siswa_objects[] = new Siswa($data['nisn'], $data['nama'], $data['kelas']);
        }
        return $siswa_objects; // Mengembalikan array berisi Objek Siswa
    }

    // === R (Read One/Find) ===
    public function findByNisn(string $nisn): ?Siswa {
        foreach ($_SESSION[self::SESSION_KEY] as $data) {
            if ($data['nisn'] === $nisn) {
                return new Siswa($data['nisn'], $data['nama'], $data['kelas']);
            }
        }
        return null; // Tidak ditemukan
    }
    
    // === U (Update) ===
    public function updateSiswa(string $nisn, string $nama, string $kelas): bool {
        foreach ($_SESSION[self::SESSION_KEY] as $key => $data) {
            if ($data['nisn'] === $nisn) {
                // Langsung update array di session
                $_SESSION[self::SESSION_KEY][$key]['nama'] = $nama;
                $_SESSION[self::SESSION_KEY][$key]['kelas'] = $kelas;
                return true;
            }
        }
        return false;
    }

    // === D (Delete) ===
    public function deleteSiswa(string $nisn): bool {
        foreach ($_SESSION[self::SESSION_KEY] as $key => $data) {
            if ($data['nisn'] === $nisn) {
                // Menghapus item dari array session
                array_splice($_SESSION[self::SESSION_KEY], $key, 1);
                return true;
            }
        }
        return false;
    }
}
?>

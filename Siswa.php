<?php
/**
 * File: Siswa.php
 * Peran: Model/Entity
 * Konsep PBO: Enkapsulasi, Class & Object.
 */
class Siswa {
    // Properti didefinisikan sebagai private (Enkapsulasi)
    private string $nisn;
    private string $nama;
    private string $kelas;

    // 1. Konstruktor: Otomatis dipanggil saat objek dibuat
    public function __construct(string $nisn, string $nama, string $kelas) {
        $this->nisn = $nisn;
        $this->nama = $nama;
        $this->kelas = $kelas;
    }

    // 2. Getters: Metode public untuk membaca nilai properti private
    public function getNisn(): string {
        return $this->nisn;
    }

    public function getNama(): string {
        return $this->nama;
    }

    public function getKelas(): string {
        return $this->kelas;
    }

    // 3. Setters: Metode public untuk mengubah nilai properti (Hanya yang boleh diubah)
    public function setNama(string $nama): void {
        $this->nama = $nama;
    }

    public function setKelas(string $kelas): void {
        $this->kelas = $kelas;
    }

    // 4. Helper: Metode untuk mengkonversi objek menjadi array
    // Diperlukan karena PHP Session menyimpan data sebagai array, bukan objek utuh.
    public function toArray(): array {
        return [
            'nisn' => $this->nisn,
            'nama' => $this->nama,
            'kelas' => $this->kelas,
        ];
    }
}
?>


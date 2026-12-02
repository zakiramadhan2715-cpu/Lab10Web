<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

// Tiga object dengan data berbeda
$mhs1 = new Mahasiswa("2024001", "Andi Pratama", "Teknik Informatika");
$mhs2 = new Mahasiswa("2024002", "Siti Aisyah", "Sistem Informasi");
$mhs3 = new Mahasiswa("2024003", "Budi Santoso", "Teknik Komputer");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 1 - Class Mahasiswa</title></head>
<body>
<h2>Sebelum perubahan</h2>
<h3>Mahasiswa 1</h3><?php $mhs1->tampilkanData(); ?>
<h3>Mahasiswa 2</h3><?php $mhs2->tampilkanData(); ?>
<h3>Mahasiswa 3</h3><?php $mhs3->tampilkanData(); ?>

<?php $mhs2->ubahProgramStudi("Data Science"); ?>

<h2>Setelah program studi Mahasiswa 2 diubah</h2>
<h3>Mahasiswa 1 (tidak berubah)</h3><?php $mhs1->tampilkanData(); ?>
<h3>Mahasiswa 2 (berubah)</h3><?php $mhs2->tampilkanData(); ?>
<h3>Mahasiswa 3 (tidak berubah)</h3><?php $mhs3->tampilkanData(); ?>
</body>
</html>
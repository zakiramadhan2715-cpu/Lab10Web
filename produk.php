<?php
class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode  = $kode;
        $this->nama  = $nama;
        $this->harga = max(0, (int)$harga);
        $this->stok  = max(0, (int)$stok);
    }

    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru < 0) return false;   // harga tidak boleh negatif
        $this->harga = (int)$hargaBaru;
        return true;
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah <= 0) return false;     // jumlah harus positif
        $this->stok += (int)$jumlah;
        return true;
    }

    public function tampilkanInfo()
    {
        echo "Kode: " . htmlspecialchars($this->kode) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . $this->stok . "<br>";
    }
}

$p1 = new Produk("P001", "Keyboard Mekanik", 450000, 10);
$p2 = new Produk("P002", "Mouse Wireless", 150000, 25);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan Pengayaan A - Class Produk</title></head>
<body>
<h2>Produk awal</h2>
<h3>Produk 1</h3><?php $p1->tampilkanInfo(); ?>
<h3>Produk 2</h3><?php $p2->tampilkanInfo(); ?>

<?php
$p1->ubahHarga(475000);
$p1->tambahStok(5);
$p2->ubahHarga(-1);   // ditolak (negatif), harga tidak berubah
$p2->tambahStok(0);   // ditolak (bukan angka positif), stok tidak berubah
?>
<h2>Setelah ubahHarga() dan tambahStok()</h2>
<h3>Produk 1 (harga 475.000, stok 15)</h3><?php $p1->tampilkanInfo(); ?>
<h3>Produk 2 (tidak berubah, perubahan ditolak)</h3><?php $p2->tampilkanInfo(); ?>
<?php
// $p1->harga = 0;  // Error: property private tidak bisa diakses dari luar class
?>
</body>
</html>

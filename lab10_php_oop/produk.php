<?php
// Latihan Pengayaan A - Class Produk
class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru >= 0) $this->harga = $hargaBaru;
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah > 0) $this->stok += $jumlah;
    }

    public function tampilkanInfo()
    {
        echo "Kode: " . htmlspecialchars($this->kode) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . (int)$this->stok . " unit<br>";
    }
}

$p = new Produk("P001", "Keyboard Mekanik", 450000, 10);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Pengayaan A - Class Produk</title></head>
<body style="font-family:Arial">
<h2>Pengayaan A &mdash; Class Produk</h2>
<h3>Data awal</h3>
<p><?php $p->tampilkanInfo(); ?></p>
<?php $p->ubahHarga(475000); $p->tambahStok(5); ?>
<h3>Setelah ubahHarga(475000) dan tambahStok(5)</h3>
<p><?php $p->tampilkanInfo(); ?></p>
</body>
</html>

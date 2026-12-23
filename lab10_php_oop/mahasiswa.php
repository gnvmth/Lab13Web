<?php
// Latihan 1 - Class dan Object: Mahasiswa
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

$m1 = new Mahasiswa("2021001", "Andi Pratama", "Teknik Informatika");
$m2 = new Mahasiswa("2021002", "Rina Lestari", "Sistem Informasi");
$m3 = new Mahasiswa("2021003", "Dewi Anggraini", "Teknik Elektro");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 1 - Class Mahasiswa</title></head>
<body style="font-family:Arial">
<h2>Latihan 1 &mdash; Class Mahasiswa</h2>

<h3>Data awal</h3>
<p><?php $m1->tampilkanData(); ?></p>
<p><?php $m2->tampilkanData(); ?></p>
<p><?php $m3->tampilkanData(); ?></p>

<?php $m2->ubahProgramStudi("Manajemen Informatika"); ?>
<h3>Setelah mahasiswa ke-2 mengubah program studi</h3>
<p><?php $m1->tampilkanData(); ?></p>
<p><b><?php $m2->tampilkanData(); ?></b></p>
<p><?php $m3->tampilkanData(); ?></p>
<p><i>Bukti independen: hanya object <code>$m2</code> yang berubah; <code>$m1</code> dan <code>$m3</code> tetap.</i></p>
</body>
</html>

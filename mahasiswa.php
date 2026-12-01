<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim          = $nim;
        $this->nama         = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($prodiBaru)
    {
        $this->programStudi = $prodiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi, ENT_QUOTES, "UTF-8") . "<br><br>";
    }
}

$mhs1 = new Mahasiswa("312510001", "Andi Pratama", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510002", "Budi Santoso", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510003", "Citra Lestari", "Teknik Komputer");

echo "<h3>Data Awal Mahasiswa</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();

$mhs1->ubahProgramStudi("Rekayasa Perangkat Lunak");

echo "<h3>Setelah mhs1 Mengubah Program Studi</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();

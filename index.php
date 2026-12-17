
<?php

require_once 'Mahasiswa.php';
require_once 'Produk.php';

echo "<h1>PROGRAM PBO PERTEMUAN 2</h1>";

echo "<h2>DATA MAHASISWA</h2>";

$mahasiswa1 = new Mahasiswa(
    "24.24.033014",
    "Ahmad Maulandani Kevin",
    "Informatika",
    3.80
);

$mahasiswa2 = new Mahasiswa(
    "24.24.033015",
    "Andi Saputra",
    "Sistem Informasi",
    3.45
);

$mahasiswa3 = new Mahasiswa(
    "24.24.033016",
    "Budi Santoso",
    "Informatika",
    2.90
);

$daftarMahasiswa = [
    $mahasiswa1,
    $mahasiswa2,
    $mahasiswa3
];

foreach ($daftarMahasiswa as $mahasiswa) {
    echo "<hr>";
    $mahasiswa->info();
    echo "Predikat : " . $mahasiswa->predikat() . "<br>";
}

echo "<h2>DATA PRODUK</h2>";

$produk1 = new Produk("Laptop", 7500000, 5);
$produk2 = new Produk("Mouse", 150000, 10);
$produk3 = new Produk("Keyboard", 350000, 8);

$daftarProduk = [
    $produk1,
    $produk2,
    $produk3
];

foreach ($daftarProduk as $produk) {
    echo "<hr>";
    $produk->info();
}

?>

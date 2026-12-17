
<?php

class Produk
{
    public $nama;
    public $harga;
    public $stok;

    public function __construct($nama, $harga, $stok)
    {
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    public function totalNilai()
    {
        return $this->harga * $this->stok;
    }

    public function info()
    {
        echo "Nama Produk : " . $this->nama . "<br>";
        echo "Harga       : Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok        : " . $this->stok . "<br>";
        echo "Total Nilai : Rp " . number_format($this->totalNilai(), 0, ',', '.') . "<br>";
    }
}
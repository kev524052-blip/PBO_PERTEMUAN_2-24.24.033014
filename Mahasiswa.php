
<?php

class Mahasiswa
{
    public $nim;
    public $nama;
    public $prodi;
    public $ipk;

    public function __construct($nim, $nama, $prodi, $ipk)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->prodi = $prodi;
        $this->ipk = $ipk;
    }

    public function info()
    {
        echo "NIM   : " . $this->nim . "<br>";
        echo "Nama  : " . $this->nama . "<br>";
        echo "Prodi : " . $this->prodi . "<br>";
        echo "IPK   : " . $this->ipk . "<br>";
    }

    public function predikat()
    {
        if ($this->ipk >= 3.51) {
            return "Cumlaude";
        } elseif ($this->ipk >= 3.01) {
            return "Sangat Memuaskan";
        } else {
            return "Memuaskan";
        }
    }
}

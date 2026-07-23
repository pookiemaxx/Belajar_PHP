<?php

class Barang 
{
    public $nama;
    public $kode;

    // __construct untuk mengisi data otomatis saat objek dibuat
    public function __construct($nama, $kode) 
    {
        $this->nama = $nama;
        $this->kode = $kode;
    }

    // __toString agar objek bisa langsung di-echo menjadi string
    public function __toString() 
    {
        return "Ini adalah barang {$this->nama} dengan kode {$this->kode}.";
    }
}

// Pengujian membuat objek baru
$barang1 = new Barang("Laptop", "B001");
$barang2 = new Barang("Mouse", "B002");
$barang3 = new barang("Keyboard", "B003");
$barang4 = new barang("VGA", "B004");

// Menampilkan hasil di browser
echo $barang1 . "<br>";
echo $barang2 . "<br>";
echo $barang3 . "<br>";
echo $barang4 . "<br>"; 

?>
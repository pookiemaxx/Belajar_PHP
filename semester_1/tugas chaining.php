<?php

class mahasiswa
{
    private $nama;
    private $kelas;
    private $jurusan;
    private $nilai;

    public function setNama ($nama)
    {
        echo "Nama:   $nama   <br>";
        return $this;
    }

    public function setKelas ($kelas)
    {
        echo "Kelas:   $kelas  <br>";
        return $this;
    }

    public function setJurusan ($jurusan)
    {
        echo "Jurusan:   $jurusan  <br>";
        return $this;
    }

    public function setNilai ($nilai)
    {
        echo "Nilai:   $nilai  <br>";
        return $this;
    }

    public function tampilkan(){
        echo "Nama $this->nama <br>";
        echo "Kelas $this->kelas <br>";
        echo "Jurusan $this->jurusan <br>";
        echo "Nilai $this->nilai <br>";
    }
}

$mhs = new mahasiswa();

$mhs->setNama("Imran")
    ->setKelas("XI RPL 2")
    ->setJurusan("Rekayasa Perangkat Lunak")
    ->setNilai(90);
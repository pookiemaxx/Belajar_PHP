<?php

class mahasiswa
{
    public function isiNama ($nama)
    {
        echo "Nama:   $nama   <br>";
        return $this;
    }

    public function isiKelas ($kelas)
    {
        echo "Kelas:   $kelas  <br>";
        return $this;
    }

    public function isiJurusan ($jurusan)
    {
        echo "Jurusan:   $jurusan  <br>";
        return $this;
    }
}

$mhs = new mahasiswa();

$mhs->isiNama("Imran")
    ->isiKelas("XI RPL 2")
    ->isiJurusan("Rekayasa Perangkat Lunak");
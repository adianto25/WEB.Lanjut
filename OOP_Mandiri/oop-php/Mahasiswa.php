<?php
class Mahasiswa
{
    var $nim;
    var $nama;
    var $programStudi;

    function setData($nim, $nama, $prodi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $prodi;
    }

    function getData()
    {
        return [
            "NIM" => $this->nim,
            "Nama" => $this->nama,
            "Program Studi" => $this->programStudi
        ];
    }

    function tampilkanData()
    {
        echo "Data Mahasiswa: <br>";
        echo "NIM: " . $this->nim . "<br>";
        echo "Nama: " . $this->nama . "<br>";
        echo "Program Studi: " . $this->programStudi . "<br><br>";
    }
}
?>
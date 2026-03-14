<?php
class Calculator
{
    private $data = [];

    public function __call($name, $arguments)
    {
        if ($name == 'tambah') {
            $jumlah = count($arguments);
            if ($jumlah == 2) {
                return $arguments[0] + $arguments[1];
            } elseif ($jumlah == 3) {
                return $arguments[0] + $arguments[1] + $arguments[2];
            }
        }
    }

    public function __set($name, $value)
    {
        $this->data[$name] = $value;
    }

    public function __get($name)
    {
        return $this->data[$name];
    }
}

$hitung = new Calculator();

$hitung->nama = "Kalkulator Sederhana"; 
echo "Nama: " . $hitung->nama . "<br>";

echo "Hasil (2 argumen): " . $hitung->tambah(5, 3) . "<br>"; 
echo "Hasil (3 argumen): " . $hitung->tambah(5, 3, 2);      
?>
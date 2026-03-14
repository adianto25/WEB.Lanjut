<?php
class Calculator
{
    private $data = [];

    public function __set($name, $value)
    {
        echo "Mengisi property <em>$name</em> dengan nilai <strong>$value</strong> <br>";
        $this->data[$name] = $value;
    }

    public function __get($name)
    {
        echo "Mengambil nilai property <em>$name</em> : ";
        return "<strong>" . $this->data[$name] . "</strong>";
    }

    public function __call($name, $arguments)
    {
        if($name == "tambah")
        {
            $jumlah = count($arguments);
            
            if($jumlah == 2)
            {
                echo "Penjumlahan 2 angka: " . ($arguments[0] + $arguments[1]);
            }
            elseif($jumlah == 3)
            {
                echo "Penjumlahan 3 angka: " . ($arguments[0] + $arguments[1] + $arguments[2]);
            }
            else
            {
                echo "Jumlah parameter tidak didukung";
            }
        }
    }
}

$hitung = new Calculator();

echo "<h3>Overloading Property</h3>";
$hitung->nama = "Kalkulator Sederhana";
$hitung->merk = "Seiko";
echo $hitung->nama;
echo "<br>";
echo $hitung->merk;
echo "<hr>";

echo "<h3>Overloading Method</h3>";
$hitung->tambah(5,3);
echo "<br>";
$hitung->tambah(5,3,2);
?>
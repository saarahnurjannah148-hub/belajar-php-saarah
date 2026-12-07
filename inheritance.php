<?php

class MobilBalap {
    public $merk;
    protected $krcrpatan;
    private $warna;

    public static $jumlah_Mobil = 0;
    public function __construct($merk,$kecepatan,$warna){

        $this->merk = $merk;
        $this->kecepatan = $kecepatan;
        $this->warna = $warna;

        self::$jumlah_Mobil++;

        echo "MobilBalap {$this->merk} berhasil dibuat.<br>";
    }
public function __destruct() {

    echo "Objek MobilBalap{$this->merk} telah dihapus .<br>";
}
public function tancapGas() {

    echo $this->merk . " ngebut " . $this->kecepatan . "<br>";
}
public function tampilKanData() {

    echo "merk: " . $this->merk . "<br>";
    echo "kecepatan: " . $this->kecepatan . "<br>";
    echo "warna: " . $this->warna . "<br>";
}
public static function getJumlah__Mobil() {

    return self::$jumlah_Mobil;
  }
}
class BMW extends MobilBalap {
    public function tampilkanInfoBMW() {
        echo "<b>Informasi BMW</b><br>";
        echo "merk: " . $this->merk . "<br>";
        echo "kecepatan: " . $this->kecepatan . "<br>";
        $this-> tancapGas();
       }
}
$BMW= new BMW("BMW M4", 260, "putih");

$Toyota= new MobilBAlap("Toyota", 230,"merah");
$Ferrari= new MobilBalap("Ferrari", 250, "biru");
$Lamborghini= new MobilBalap("Lamborghini", 245,"kuning");
echo "<hr>";

$BMW->tampilkanInfoBMW();
echo "<hr>";

$Toyota->tancapGAs();
$Ferrari->tancapGas();
$Lamborghini->tancapGas();
echo "<hr>";

echo "merk BMW: " . $BMW->merk . "<br>";
echo "<hr>";

echo "Total mobil yang balapan: "
    . MobilBalap::getJumlah__Mobil() . " buah.<hr>";



    unset($BMW);

    if (isset($BMW)) {

        echo "Objek masih ada di memori.<br>";
   
    } else {

        echo "Objek BMW sudah tidak ada di memori.<br>";
    }

    ?>
<?php
class Rumah
{
    //Property
    //Visibility + nama property + default value (opsional)
    public $warna;

    //Fungsi yang pertama kali dijalankan oleh sebuah object
    public function __construct($warna)
    {
        $this->warna = $warna;
    }

    //Visibility + Function + nama method
    public function getWarna()
    {
        return "Ini Rumah";
    }
};

class mobil extends Rumah {

}

function hello(Rumah $rumah){
    return "ini rumah milik class Rumah yang berwarna $rumah->warna";
}

$rumahSaya = new Rumah("Pink");

echo hello($rumahSaya);

echo "<br>";
echo "<br>";
echo "<br>";

//Tampilkan menggunakan echo
echo $rumahSaya -> getWarna();

echo "<br>";
echo "<br>";
echo "<br>";
echo "<br>";

var_dump($rumahSaya);
<?php

//CLASS INDUK (PARENT CLASS)

class Hero {
    // 1. PUBLIC: Bisa diakses dari mana saja
    public $nama;

    // 2. PROTECTED: Bisa diakses class induk dan turunannya
    protected $attackpower;

    // 3. PRIVATE: Hanya bisa diakses di dalam class Hero
    private $health;

    //properti statis milik class
    public static $jumlah_hero = 0;

    //CONSTRUCTOR
    public function __construct ($nama, $attackpower, $health){

        $this->nama = $nama;
        $this->attackpower = $attackpower;
        $this->health = $health;

        self::$jumlah_hero++;

        echo "Hero {$this->nama} berhasil dibuat.<br>";
    }

    // DESTRUCTOR
    public function __destruct(){

        echo "Objek hero {$this->nama} telah dihapus.<br>";
    }

    //method PUBLIC
    public function menyerang() {

        //Bisa mengakses private karena berada di class Hero
        echo $this->nama . " menebas " . $this->health . "<br>";
    }

    // Method PUBLIC untuk menampilkan data
    public function tampilkanData() {

        echo "Nama: " . $this->nama . "<br>";
        echo "Attackpower: " . $this->attackpower . "<br>";
        echo "Health: " . $this->health . "<br>";
    }

    // Method STATIC
    public static function getJumlahHero() {

        return self::$jumlah_hero;
    }
}

// CLASS TURUNAN (CHILD CLASS)

class Yorichi extends Hero {

    //method PUBLIC milik class Yorichi
    public function tampilkanInfoToji() {
        echo "<b>Informasi Toji</b><br>";

        //PUBLIC: Bisa diakses
        echo "Nama: " . $this->nama . "<br>";

        //PROTECTED: Bisa diakses oleh class turunan
        echo "Attackpower: " . $this->attackpower . "<br>";

        //PRIVATE: Tidak bisa diakses langsung dari class turunan
        //echo $this->health; //akan menghasilkan error

        //memanggil method public milik class induk
        $this->menyerang();
    }
}

//MEMBUAT OBJEK

//Objek dari class turunan
$toji = new Yorichi("Toji", '25', '35');

//Objek dari class induk
$yorichi = new Hero("Yorichi", '25', '100');

echo "<hr>";

//MENGAKSES OBJEK

//Memanggil method class turunan
$toji->tampilkanInfoToji();

echo "<hr>";

//Memanggil method class induk
$yorichi->menyerang();

echo "<hr>";

//MENGAKSES PROPERTI PUBLIC

echo "Nama yorichi: " . $yorichi->nama . "<br>";
//Protected dan private tidak bisa diakses langsung dari luar class
//echo $yorichi->attackpower; // ERROR
//echo $yorichi->health; // ERROR

echo "<hr>";

//MENGAKSES PROPERTI STATIC

echo "Total hero yang berhasil dibuat: " . Hero::getJumlahHero() . " jenis.<br>";

echo "<hr>";

//MENGHAPUS OBJEK

unset ($yorichi);

if (isset($yorichi)) {

    echo "Objek masih ada di memori.<br>";

} else {

    echo "Objek yorichi sudah tidak ada di memori.<br>";
}

?>
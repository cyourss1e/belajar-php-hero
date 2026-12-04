<?php

class Hero {
    //properti non-statis (milik objek, bisa diakses dengan $this)
    public $nama;
    public $attackpower;
    public $health;

    //properti statis (milik kelas/bersama, diakses dengan self::)
    public static $jumlah_hero = 0;

    public function __construct ($nama, $attackpower, $health) {
        //menggunakan $this untuk mengisi data masing-masing objek
        $this->nama = $nama;
        $this->attackpower = $attackpower;
        $this->health = $health;

        //menggunakan self:: untuk mengakses dan menambah nilai properti statis kelas
        self::$jumlah_hero++;
    }
    //otomatis dipanggil saat objek dihapus atau script selesai
    public function __destruct() {
        echo "Objek hero <b>{$this->nama}</b>telah dihapus dari memori komputer.<br>";
    }
    //method non-statis (milik objek)
    public function menyerang() {
        echo $this->nama . " (" . $this->attackpower . ") menebas " . $this->health . "<br>";
    }

    //method statis (milik kelas, diakses tanpa instansiasi objek)
    public static function getJumlahHero() {
        //menggunakan self:: untuk mengakses properti statis di dalam method statis
        return self::$jumlah_hero;
    }
}

//membuat objek (constructor dipanggil, self::$jumlah_hero bertambah)
$yorichi = new Hero ("yorichi", '25', '100');

//memanggil method objek menggunakan $this
$yorichi->menyerang();

echo "<hr>";

//memanggil method statis menggunakan nama kelas dan self:: (tanpa membuat objek baru)
echo "Total hero yang berhasil dibuat: " . 
Hero::getJumlahHero() . " jenis.<br>";

unset ($yorichi);
if (isset($yorichi)) {
    echo "Status: Objek masih ada di memori.<br>";
    $yorichi->menyerang();
}else{
    echo "sudah tidak ada di memori <br>";
}

?>
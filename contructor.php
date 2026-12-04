<?php

class Hero {
    public $nama;
    public $attackpower;
    public $health;

    public function __construct ($nama, $attackpower, $health) {
        $this-> nama = $nama;
        $this-> attackpower = $attackpower;
        $this-> health = $health;
    }
    public function menyerang() {
        echo $this->nama . "menebas" . $this->health . "<br>";
    }
}

//Object
$yorichi = new Hero ("Yorichi", '25', '100');

//Memanggil method
$yorichi->menyerang();

?>
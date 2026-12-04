<?php
class hero{
    public $nama;
    public $attackpower;
    public $health;
    public $serangan;
    public function __construct($nama, $attackpower, $health, $serangan){
$this -> nama = $nama;
$this -> attackpower = $attackpower;
$this -> health = $health;
$this -> serangan = $serangan;
}
public function TerimaSerangan(){
    echo $this-> nama ."damage". $this-> serangan ."<br>";
}
}
//object
$yorichi = new Hero ("yorichi", '25', '100', "tebasan");

$yorichi->TerimaSerangan();
?>
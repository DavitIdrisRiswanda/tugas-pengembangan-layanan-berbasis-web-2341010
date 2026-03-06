<?php

class Person {
    public $firstName;
    public $lastName;

    public function __construct($firstName, $lastName){
        $this->firstName = $firstName;
        $this->lastName = $lastName;
    }

    public function sayHello($name){
        return "Hello $name, saya $this->firstName $this->lastName";
    }

    public function sayGoodBye($name){
        return "Good bye $name, dari $this->firstName $this->lastName";
    }
}

class Car {
    public $name;
    public $brand;

    public function __construct($name, $brand){
        $this->name = $name;
        $this->brand = $brand;
    }

    public function startEngine(){
        return "Mobil $this->name dari $this->brand mesin dinyalakan";
    }

    public function stopEngine(){
        return "Mobil $this->name dari $this->brand mesin dimatikan";
    }
}


$eko = new Person("Eko","Eko");
$joko = new Person("Joko","Nugroho");
$budi = new Person("Budi","Nugraha");

echo $eko->sayHello("Joko");
echo "<br>";
echo $joko->sayGoodBye("Budi");
echo "<br><br>";


$avanza = new Car("Avanza","Toyota");
$almaz = new Car("Almaz","Wuling");
$mobilio = new Car("Mobilio","Honda");

echo $avanza->startEngine();
echo "<br>";
echo $almaz->startEngine();
echo "<br>";
echo $mobilio->stopEngine();

?>
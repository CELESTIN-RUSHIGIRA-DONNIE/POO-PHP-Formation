<?php

class Person
{
    public $name;
    public $lastname;
    public $age;
 
    public static $totlaCount = 0;
    public function __construct($name, $lastname, $age)
    {
        $this->name=$name;
        $this->lastname=$lastname;
        $this->age=$age;

        static::$totlaCount++;
    }

    public static function getTotlaCount()
    {
        return static::$totlaCount;
    }

    public function fullname()
    {
        return sprintf("%s  %s", $this->name, $this->lastname);
        // return $this->name . ' - ' . $this->lastname;
    }
    public function getAge()
    {
        return $this->age * 365;
    }
 
}

$person1 = new Person('RUSHIGIRa', 'RONDE', 24);
$person2 = new Person('donnIE', 'THEOPHILE', 39);
// $person2 = new Person('donnIE', 'THEOPHILE', 39);


// echo Person::getTotlaCount();   
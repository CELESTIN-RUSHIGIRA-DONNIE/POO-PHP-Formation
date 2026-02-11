<?php

class Policier extends Person
{
    private $grade;
    public function __construct($name, $lastname, $age, $grade)
    {
        parent::__construct($name, $lastname, $age,);
        $this->grade=$grade;
        
        // static::$totlaCount++;
    }
    public function fullname()
    {
        return parent::fullname() . ', policier' .$this->grade;
        // $fullName = parent::fullname();
        // return $fullame . ', Policier ' .$this->grade;
    }
}
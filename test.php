<?php

class A
{
    public function toto($x)
    {
        echo "Bonjour " . __CLASS__;
    }
}

class B extends A
{
    public function toto($x)
    {
        echo "Bonjour ". __CLASS__;
    } 
}

(new B)->toto(5); 
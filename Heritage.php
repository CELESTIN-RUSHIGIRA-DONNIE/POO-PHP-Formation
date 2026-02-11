<?php

// require 'Papa.php';
// require 'Enfant.php';

require 'Form.php';
require 'Carre.php';
require 'Triange.php';
require 'Cercle.php';
require 'Person.php';
require 'Policier.php';


// echo (new Enfant)->getNombretete();
// echo (new Policier('DONNIE', 'RUSHIGIRA', 24, 'general'))->fullname();

// echo (new Cercle)->aire();

class Boom
{
    public function test(Form $form)
    {
        echo $form->aire();
    }
}

(new Boom)->test(new Triangle());
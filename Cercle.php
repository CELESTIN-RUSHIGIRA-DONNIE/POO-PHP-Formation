<?php

class Cercle implements Form
{
    private $rayon = 4;
    public function aire()
    {
        return pi() * ($this->rayon ** 2);
    }
}
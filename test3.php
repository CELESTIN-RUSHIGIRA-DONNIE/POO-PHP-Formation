<?php

class Person
{
    private $name;
    
    public function __construct($name)
    {
        $this->name = $name;
    }
    public function favorite(Team $team)
    {
        $team->favorite();
    }
}

class Team
{
    private $name;
    private $nombreFans = 0;

    public function __construct($name)
    {
        $this->name = $name;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getNombreFans()
    {
        return $this->nombreFans;
    }
    public function favorite()
    {
        $this->nombreFans++;
    }

}

class League
{
    private $name;
    private $teams = [];

    public function __construct($name)
    {
        $this->name = $name;
    }

    public function getName()
    {
        return $this->name;
    }
    public function addTeam(Team $team)
    {
        $this->teams[] = $team;
    }
    public function getTeamsCount()
    {
        return count($this->teams);
    }
}

$barcelona = new Team("Barcelona");
$realMadrid = new Team("Real Madrid");

$person1 = new Person("Alice");
$person2 = new Person("Bob");
$person1->favorite($barcelona);
$person2->favorite($realMadrid);
$person1->favorite($realMadrid);

echo $barcelona->getName() . ' à ' . $barcelona->getNombreFans() . ' Fans'. "\n";
echo $realMadrid->getName() . ' à ' . $realMadrid->getNombreFans() . ' Fans'. "\n";

$liga = new League("La Liga");
$liga->addTeam($barcelona);
$liga->addTeam($realMadrid);
echo $liga->getName() . " a " . $liga->getTeamsCount() . " équipes.\n";

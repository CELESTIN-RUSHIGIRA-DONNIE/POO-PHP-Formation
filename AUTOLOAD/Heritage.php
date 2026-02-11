<?php
require 'src/helpers.php';

// use OOP\{Person, Team, League};

use OOP\Person;
use OOP\Teams\Team;
use OOP\League;

// require_once 'src/Person.php';
// require_once 'src/Team.php';
// require_once 'src/League.php';

echo random_number();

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

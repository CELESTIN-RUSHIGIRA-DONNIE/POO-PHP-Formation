<?php

class BankAccount
{
    const TAX =0.08;
    // private static $tax = 0.08;
    public $accountNumber;
    private $balance = 0;
    public function __construct($accountNumber)
    {
        $this->accountNumber=$accountNumber;
        // static::$tax= rand(0,10);
    }

    // public static function getTax()
    // {
    //     return static::$tax; 
    //     // return static::TAX
    // }

    public function setBalance($balance)
    {
        if($balance < 10000)
        {
            throw new Exception("L'argent est trop petit");
        }
        $this->balance = $balance;
    }
    public function getBalance()
    {
        return $this->balance * 100;
    }
}

$CompteBancaireDonnie = new BankAccount("3049u9u2");
// var_dump($CompteBancaireDonnie);
$CompteBancaireDonnie->setBalance(50000);
// $CompteBancaireDonnie->setBalance(5000);
var_dump($CompteBancaireDonnie->getBalance()) ;

var_dump(BankAccount::TAX);

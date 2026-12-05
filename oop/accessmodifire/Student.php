<?php 
 class Student{
    public $name;
    public $age;
    public $address;
    function __construct($name, $age, $address)
    {
        $this->name=$name;
        $this->age=$age;
        $this->address=$address;
    }
    // function __destruct()
    // {
    //    echo "i am destruct method";
    // }
 }

//  $student= new Student();
//  $student->name= "Rashed";
//  $student->age= "25";
//  $student->address= "Dhaka";

 $student = new Student("Rashed", 25, "Dhaka");
 // echo $student->name;
 class Person{
    public $name = "masud";
    private $balance = "50000";
    protected $car = "BMW";
    function getBalance(){
     return  $this->balance;
    }
    function setBalance($newBalance){
        $this->balance += $newBalance;
    }
 }
 class Employee extends Person{
   function setCar($b){
     $this->car = $b;
   }
   function getCar(){
     return $this->car;
   }
 }


//  $person= new Person();
//  $person->name= "Rashed";
//  $person->setBalance(2000);
//  echo $person->getBalance();

echo $person->name;

// $emp= new Employee();

// $emp->setCar("Marchedis");

// echo  $emp->getCar();


?>
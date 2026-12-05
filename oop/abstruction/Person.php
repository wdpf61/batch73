<?php
abstract class Person
{
    public $name;
    public $phone;
    public $address;
    function __construct($name, $phone, $address)
    {
        $this->name = $name;
        $this->phone = $phone;
        $this->address = $address;
    }
  abstract function showInfo();

   final function greet(){
        return "Hello $this->name";
    }
    
}


 class Student extends Person
{
    static $schoolName = "Peace School";
    public const ACCADEMIC_YEAR= 2026;       //class constant
    public $roll;
    public $className;
    function __construct($name, $phone, $address, $roll, $className)
    {
        parent::__construct($name, $phone, $address);
        $this->roll = $roll;
        $this->className = $className;
    }

 
    function showInfo()
    {
       return "$this->name | $this->phone | $this->address |  $this->roll |   $this->className ";
    }

    static function schoolAddress(){
        return "Kazipara Metro station";
    }

    // function greet(){
    //    return "Hello Student $this->name";
    // }
}

class Employee extends Person
{
    private $salary;
    public $designation="Manager";

    function setSalary($newSalary)
    {
        $this->salary = $newSalary;
    }

    function getSalary()
    {
        return $this->salary;
    }

       function showInfo()
    {
       return "$this->name | $this->phone | $this->address |  $this->salary |   $this->designation ";
    }

    //  function greet(){
    //    return "Hello Employee $this->name";
    // }

}

$emp1= new Employee("Rashed", "54545", "Dhaka");
$emp1->setSalary(50000);


echo $emp1->showInfo();

echo $emp1->greet();

echo Student::$schoolName;
echo Student::schoolAddress();     // :: scope resulation

echo Student::ACCADEMIC_YEAR;      //class constant










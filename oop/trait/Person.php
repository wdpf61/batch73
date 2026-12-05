<?php
class Person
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
    function getPhone()
    {
        return $this->phone;
    }
    function getAddress()
    {
        return $this->address;
    }
}


class Student extends Person
{
    use LoginSystem;
    public $roll;
    public $className;
    function __construct($name, $phone, $address, $roll, $className)
    {
        parent::__construct($name, $phone, $address);
        $this->roll = $roll;
        $this->className = $className;
    }
}

class Employee extends Person
{
    use LoginSystem;
    private $salary;
    public $designation;
    function setSalary($newSalary)
    {
        $this->salary = $newSalary;
    }

    function getSalary()
    {
        return $this->salary;
    } 
}


trait LoginSystem{
   function log($message){
      echo "this is form Loginsystem $message";
   }

   function getInfo($information){
      echo "$information";
   }
 
}


$student1= new Student("Rashed", "5465", "dhaka", "5465", "ten");
$student1->log("Rashed");
$student1->getInfo("abc 12345");





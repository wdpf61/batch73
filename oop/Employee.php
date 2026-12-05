<?php 
class Employee{
    public $name;
    public $salary;

   public function __construct($name, $salary)
   {
     $this->name= $name;
     $this->salary= $salary;
   }
   public function getSalary(){
     return $this->salary;
   }
}

$employee1= new Employee("Rashed", 20000);
echo $employee1->getSalary();





?>
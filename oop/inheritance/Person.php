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
    function setDesignation($deg)
    {
        $this->designation = $deg;
    }

    function getDesignation()
    {
        return $this->designation;
    }

    function showInfo()
    {
        return "
              Name:$this->name <br>
              Phone:$this->phone <br>
              Address:$this->address <br>
              Salary:{$this->getSalary()} <br>
              Designation:{$this->getDesignation()} <br>
      
              ";
    }

    static function dispalyEmployee()
    {
        $html = "<table border='1'>";
        $html .= "<tr>";
        $html .= "<th>Name</th>";
        $html .= "<th>Phone</th>";
        $html .= "<th>Address</th>";
        $html .= "<th>salary</th>";
        $html .= "<th>Designation</th>";
        $html .= "</tr>";


        $data = file("employee_data.txt");
        foreach ($data as $emp) {
            list($name, $phone, $address, $salary, $designation)=explode(",", $emp);
            $html .= "
                    <tr>
                        <td>$name</td>
                        <td>$phone</td>
                        <td>$address</td>
                        <td>$salary</td>
                        <td>$designation</td>
                    </tr>
       ";
        }
      return   $html .= "</table>";
    }
}


$stu1 = new Student("Hafiz", "0123336654", "Dhaka", "5566", "nine");

//   echo $stu1->getAddress();


// $fileData = file("employee_data.txt");

// foreach ($fileData as $abc) {
//     list($name, $phone, $address, $salary, $designation) = explode(",", $abc);

//     $emp1 = new Employee($name,  $phone, $address);
//     $emp1->setSalary($salary);
//     $emp1->setDesignation($designation);
//     echo $emp1->showInfo();
//     echo "<hr>";
// }

echo Employee::dispalyEmployee();

class Abc{
function hello(){
    echo "Hello world";
}
}

class Def{
function hello(){
    echo "Hello world";
}
}


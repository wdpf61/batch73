<?php
$db = new mysqli("localhost", "root", "", "akiz_school");


class Student
{
   //public $name, $email, $age, $city, $department_id;

   //  function __construct($name, $email, $age, $city, $department_id)
   //  {
   //     $this->name= $name;
   //     $this->email= $email;
   //     $this->age= $age;
   //     $this->city= $city;
   //     $this->department_id= $department_id;
   //  }

   function save($name, $email, $age, $city, $department_id)
   {
      global $db;
      $stmt = $db->prepare(" insert into students(name, email, age, city, department_id)values(?,?,?,?,?)");
      $stmt->bind_param("ssssi", $name, $email,  $age, $city, $department_id);
      $result = $stmt->execute();
      echo json_encode($result);
   }

   function all()
   {
      global $db;
      $stmt = $db->prepare("select * from students");
      $stmt->execute();
      $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
      echo json_encode($result);
   }
   function find($id)
   {
      global $db;
      $stmt = $db->prepare("select * from students where department_id=?");
      $stmt->bind_param("i", $id);
      $stmt->execute();
      $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
      return  $result;
   }
}


if (isset($_GET["id"])) {
   $id = $_GET["id"];
   $studetn = new Student();
   $result= $studetn->find($id);
   echo json_encode($result);
}
?>
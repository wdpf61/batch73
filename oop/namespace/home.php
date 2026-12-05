<?php
//   spl_autoload_register(function($className){
//       include "model/$className.php";
//   });
use Account\Accounting;
use Student\Student;
use Teacher\Teacher;

  require_once "./vendor/autoload.php";

  $stu1= new Student();
  $teacher1= new Teacher();
  $acc= new Accounting();
 
?>
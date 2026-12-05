<?php 

// include_once "Student.php";
// include_once "Teacher.php";


spl_autoload_register(function($className){
    include "$className.php";
});

 $stu1= new Student();
 $teacher= new Teacher();

?>
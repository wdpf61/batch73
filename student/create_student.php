<?php
session_start();
if(!isset($_SESSION["user"])){
  header("location:login.php");
}
include_once "student.class.php";
if(isset($_POST["btn_submit"])){
    $id= $_POST["id"];
    $name= $_POST["name"];
    $email= $_POST["email"];
    $student= new Student($id, $name, $email);
    $student->save();
   
    echo "student saved successfully done";
    header("location:index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Create Student</h1>
    <form action="#" method="post">
        <div>
            <label for="id">Id</label>
            <input type="number" name="id">
        </div>
        <div>
            <label for="name">Name</label>
            <input type="text" name="name">
        </div>
        <div>
            <label for="email">Email</label>
            <input type="text" name="email">
        </div>
        <div>
            <input type="submit" name="btn_submit">
        </div>
    </form>

    <a href="index.php">Manage Student</a>

</body>

</html>
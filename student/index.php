<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("location:login.php");
}

require_once "student.class.php";

if(isset($_GET["delete"])){
    $id= $_GET["delete"];
    if(!empty($id)){
        Student::delete($id);
    }
    echo "Delete successful";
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
    <header>
        <h1>welcome <?php echo $_SESSION["user"] ?> login successful</h1>
        <a href="logFile.php?logout=true">Logout</a>
        <a href="create_student.php">Create Student</a>
    </header>
    <table border="1">
        <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Email</th>
            <th>Action</th>
        </tr>
        <?php
       
         $data = Student::show();
         foreach( $data  as $row){
           list($id, $name, $email) = explode(",", $row);
           echo "
               <tr>
                <td>$id</td>
                <td>$name</td>
                <td>$email</td>
                <td>
                    <a href='update_student.php?edit=$id'>Edit</a>   
                    <a onclick='return confirm(`are you sure`)' href='index.php?delete=$id'>Delete</a>
                </td>
           </tr>
           ";
         }
        ?>



         <!-- query stirng    ?name=rashed&email=rashed@gmail.com  -->

    </table>


</body>

</html>
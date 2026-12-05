<?php 
 include_once "student.class.php";

 
if(isset($_GET["edit"])){
  $id= $_GET["edit"];
  if(!empty($id)){
    $data=  Student::search($id);
    list($id,$name,$email) = $data;
  }

//   print_r($data);


 if(isset($_POST["btn_submit"])){
   $id=$_POST["id"]; 
   $name=$_POST["name"]; 
   $email=$_POST["email"]; 
   $student= new Student($id, $name, $email);
   $student->update();
   header("location:index.php");
//    echo "$id, $name, $email";
//    print_r($_POST);
 }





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
     <h1>Update Student</h1>

    <form action="" method="post">
        <div>
            <label for="id">Id</label>
            <input type="number" name="id" readonly value="<?php echo $id ?? "" ?>">
        </div>
        <div>
            <label for="name">Name</label>
            <input type="text" name="name"  value="<?php echo $name ?? "" ?>">
        </div>
        <div>
            <label for="email">Email</label>
            <input type="text" name="email"  value="<?php echo $email ?? "" ?>">
        </div>
        <div>
            <input type="submit" name="btn_submit" value="Update">
        </div>
    </form>
</body>
</html>
<?php 
 include_once "Student.php";
 if(isset($_POST["btn_submit"])){
    $id= $_POST["id"];
    echo Student::find($id);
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
   <form action="" method="post">
      <input type="text" name="id"> <br>
      <input type="submit" name="btn_submit">
   </form>

</body>
</html>
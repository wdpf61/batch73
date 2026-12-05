<?php 
session_start();
if(!isset($_SESSION["name"])){
  header("location:login.php");
  exit();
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
    <h1>Welcome <?php echo ($_SESSION["name"]) ?> </h1>
    <h1>Welcome <?php echo ($_SESSION["role"]) ?> </h1>

    <a href="login.php?logout=true">Logout</a>
</body>
</html>
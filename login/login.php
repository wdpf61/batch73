<?php
session_start();
 if(isset($_POST["btn_submit"])){
   $users= file("user.txt");
   $name= trim($_POST["name"]);
   $_password= trim($_POST["password"]);
   foreach($users as $user){
     list($username, $password, $role)= explode(",", $user);
     if($name == $username && $_password == $password){
       $_SESSION["name"]= $name;
       $_SESSION["role"]= $role;
       header("location:index.php");
     }
   }
   echo "Invalid username or password";
 }
 if(isset($_GET["logout"])){
   $_SESSION=[];
   session_destroy();
 }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
     
    </style>
</head>

<body>
    <div class="row">
        <form action="" method="post">
            <div>
                <label for="name">Username</label>
                <input type="text" name="name" placeholder="username">
            </div>
            <div>
                <label for="password">Password</label>
                <input type=" text" name="password" id="" placeholder="password">
            </div>
            <div>

                <input type="submit" name="btn_submit">
            </div>
        </form>
    </div>

</body>

</html>
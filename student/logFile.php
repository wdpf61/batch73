<?php
session_start();
if (isset($_POST["btn_submit"])) {
   
    $user = "rashed";
    $Pass = password_hash("12345", PASSWORD_DEFAULT);


    $userName = trim($_POST["username"]);
    $password = $_POST["password"];

    if ($userName == $user && password_verify($password, $Pass)){
        $_SESSION["user"] = $userName;
        $_SESSION["role"] = "admin";

        
        header("location:index.php");
    } else {
        header("location:login.php");
    }
}


if (isset($_GET["logout"])) {
    $_SESSION = [];
    session_destroy();
    header("location:login.php");
}

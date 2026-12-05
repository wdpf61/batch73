<!-- 1 logic    prime factorial largest grade
2 form validation,login 
3 file upload 

1.create a login form 
email and password 
validate the email and passwor  (8 digit)
login into a index page show the email

2. upload a file which is not more than 2 mb and pdf and show that.

3. prime number  -->

<?php
session_start();
$error = [];

$admin="rashed@gmail.com";
$pass="12345678";

if (isset($_POST["btn_submit"])) {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if (empty($email)) {
        $error["email"] = "Email is required";
    } else if (!preg_match("/^[a-zA-Z0-9_]{3,}[@][a-z]{3,}[.][a-z]{2,}$/", $email)) {
        $error["email"] = "Invalid Email ";
    }

    if (empty($password)) {
        $error["password"] = "Password is required";
    } else if (!preg_match("/^.{8,}$/", $password)) {
        $error["password"] = "minimum 8 digit is required ";
    }

    if($email == $admin  && $password == $pass){
         $_SESSION["email"]= $email;
         header("location:index.php");
    }else{
         echo "User Not found";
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
    <form action="" method="post">
        <div>
            <label for="email">Email</label>
            <input type="text" name="email">
            <span> <?php echo  htmlspecialchars($error["email"] ??  "") ?> </span>
        </div>
        <div>
            <label for="password">Password</label>
            <input type="text" name="password">
            <span> <?php echo  htmlspecialchars($error["password"] ??  "") ?> </span>
        </div>

        <div>
            <input type="submit" name="btn_submit">
        </div>
    </form>
</body>

</html>
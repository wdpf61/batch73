
<?php
  $db= new mysqli("localhost", "root", "", "akiz_school");
  if(isset($_POST["btn_login"])){
    $name= trim( $_POST["username"]);
    $password=trim($_POST["password"]) ;
     $stmt= $db->prepare("select * from users where name=? ");
     $stmt->bind_param("s",$name);
     $stmt->execute();
     $result =$stmt->get_result()->fetch_object();
      print_r($result);
     if($result && password_verify($password, $result->password)){
        echo "login successful";
     }else{
        echo "incorrect username or password";
     }

  }



?>

<form method="POST">

    <input type="text" name="username" placeholder="Username">

    <input type="text" name="password" placeholder="Password">

    <button type="submit" name="btn_login">Login</button>

</form>

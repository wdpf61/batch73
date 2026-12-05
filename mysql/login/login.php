
<?php

$conn = new mysqli("localhost", "root", "", "monipur_school");

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users
            WHERE username = 'admin'
            AND password = 'OR 1=1'";

    $result = $conn->query($sql);

    print_r($result);

    // if ($result->num_rows > 0) {
    //     echo "Login Successful";
    // } else {
    //     echo "Invalid Username or Password";
    // }
}

?>

<form method="POST">

    <input type="text" name="username" placeholder="Username">

    <input type="text" name="password" placeholder="Password">

    <button name="login">Login</button>

</form>

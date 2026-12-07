<?php
include_once "db_config.php";
function update()
{
    if (isset($_POST["name"]) && isset($_POST["email"]) && isset($_POST["id"])) {
        global $db;
        $id = $_POST["id"];
        $name = $_POST["name"];
        $email = $_POST["email"];
        $result = $db->query("update teachers set name='$name', email='$email' where id = $id");
        return $db->query("select * from teachers where id=$id")->fetch_all(MYSQLI_ASSOC);
    }
    return ["error"=>"name or email not found"];
}

response( update());
<?php
include_once "db_config.php";

function save()
{
    if (isset($_POST["name"]) && isset($_POST["email"])) {
        global $db;
        $name = $_POST["name"];
        $email = $_POST["email"];
        $result = $db->query("insert into teachers(name, email)values('$name', '$email')");
        $last_id = $db->insert_id;
        return $db->query("select * from teachers where id=$last_id")->fetch_all(MYSQLI_ASSOC);
    }
    return ["error"=>"name or email not found"];
}

response( save());



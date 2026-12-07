<?php
include_once "db_config.php";

function find()
{
    if (isset($_GET["id"])) {
        global $db;
        $id = $_GET["id"];
    
        return $db->query("select * from teachers where id=$id")->fetch_all(MYSQLI_ASSOC);
    }
    return ["error"=>"id not found"];
}

response( find());
<?php
include_once "db_config.php";
function delete()
{
    if (isset($_POST["id"])) {
        global $db;
        $id = $_POST["id"];
        $result = $db->query("delete from teachers where id=$id");
        return  $result ;
    }
    return ["error"=>"id not found"];
}
response( delete());
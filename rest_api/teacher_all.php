<?php 
  include_once "db_config.php";
  function all(){
     global $db;
     $teachers= $db->query("select * from teachers")->fetch_all(MYSQLI_ASSOC);
     return  $teachers;
  }
   response(all());
?>
<?php 
if(isset($_GET["num1"]) && isset($_GET["num2"])){
 $num1=$_GET["num1"];
 $num2=$_GET["num2"];
 echo $num1 + $num2;
}
 
if(isset($_GET["name"])){
  $fruit=$_GET["name"];

 if( $fruit == "banana"){
   echo "120";
 }else if( $fruit == "apple"){
    echo "350";
 }else if($fruit == "grape"){
    echo "450";
 }else{
     echo "not found";
 }
}

if(isset($_GET["page"])){
 $page= $_GET["page"];
 if($page== "home"){
   include "home.php";
 }else if($page== "about"){
    include "about.php";
 }else if($page== "contact"){
     include "contact.php";
 }else{
     echo "page not found";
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
     <nav>
         <a href="add.php?page=home">Home</a>|
         <a href="add.php?page=contact">Contact</a>|
         <a href="add.php?page=about">About</a>|
     </nav>
</body>
</html>
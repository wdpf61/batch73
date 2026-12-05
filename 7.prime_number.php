<?php
$result = ""; 
 if(isset($_POST["btn_submit"])){
   $number= $_POST["number"];
    function isPrime($number){
      if($number < 2){
       return false;
      }
     for($i= 2; $i < $number ; $i++){
         if( $number % $i == 0){
            return false;
         }
     }
      return true;
    }
    $result = isPrime($number) ? "$number is a Prime Number" : "$number is Not a Prime Number";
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
     <h1>Prime Number</h1>
    <form action="" method="post">
         <input type="number" name="number"> <br>
         <button type="submit" name="btn_submit">Submit</button>
    </form>

     <h1><?php echo $result; ?></h1>
</body>
</html>
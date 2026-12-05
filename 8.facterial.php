<?php
  if(isset($_POST["btn_submit"])){
    $number= $_POST["number"];
    $result= factorial($number);
  }
  function factorial($number){
   $result= 1;
    for($i=1; $i<= $number; $i++){
        $result *= $i;
    }
    return $result;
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
    <h1>Factorial</h1>
    <form action="" method="post">
         <input type="number" name="number">
         <button type="submit" name="btn_submit">Submit</button>
    </form>
    <?php   echo  isset($result)? "<h1>$result</h1>":""  ?>
    <?php   echo $result ?? "" ?>
    
</body>
</html>
<?php
 $result="";  
 if(isset($_POST["btn_submit"])){
   $num1= $_POST["number1"];
   $num2= $_POST["number2"];
   $num3= $_POST["number3"];
   if( $num1 > $num2 && $num1 > $num3){
      $result= "$num1 is the largest Number among $num1, $num2, $num3 ";
   }else if( $num2 > $num1 && $num2 > $num3){
        $result= "$num2 is the largest Number among $num1, $num2, $num3 ";
   }else{
       $result= "$num3 is the largest Number among $num1, $num2, $num3 ";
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
 <form action="" method="post">
     <div>
        <label for="number1">Number1</label>
        <input type="number" name="number1" id="number1">
     </div>
     <div>
        <label for="number2">Number2</label>
        <input type="number" name="number2" id="number2">
     </div>
     <div>
        <label for="number3">Number3</label>
        <input type="number" name="number3" id="number3">
     </div>
      <button type="submit" name="btn_submit">Submit</button>
 </form>
  <h1> Result: <?php echo $result; ?></h1>  
</body>
</html>
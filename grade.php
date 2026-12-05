<?php
 
//  print_r($_POST);


if(isset($_POST['btn_submit'])){
$grade= $_POST["grade"];
$result = "";
 if($grade >= 80){
   $result= "A+";
 }else if($grade >= 70){
   $result= "A";
 }else if($grade >= 60){
      $result= "A-";
 }else{
     $result= "Need to Imporve";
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
    <form action="#" method="post">
         <label for="grade">Grade</label>
         <input type="text" name="grade"> <br> <br>
         <button type="submit" name="btn_submit">Submit</button>
    </form> <br>

     <h1><?php echo $result ?? ""  ?></h1>
</body>
</html>

<?php
  if(isset($_POST["btn_submit"])){
   $img= $_FILES["img"];
   $name= $img["name"];
   $tmp_name= $img["tmp_name"];
   $size= $img["size"];
   $ex=strtolower(pathinfo($name, PATHINFO_EXTENSION));      
   print_r($img);
   if($size > 500 * 1024){
     echo "please upload img less than 500 kb";
   }else if(!in_array( $ex,  ["jpg", "png", "pdf"])){
        echo "please upload jpg, png, pdf fromat";
   }else{
     move_uploaded_file( $tmp_name, "./photo/$name");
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
    <form action="" method="post" enctype="multipart/form-data">

      <label for="img">Img</label>
      <input type="file" name="img" id="" /> <br>
      <input type="submit" name="btn_submit" />
    </form>
     
    <?php
       echo isset($name) ? "<embed src='./photo/$name'/>":"";
    ?>

     
</body>
</html>
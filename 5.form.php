<?php
session


  if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name= $_POST["name"];
    $email= $_POST["email"];
    $city= $_POST["city"];
    $gender= $_POST["gender"];
    $comments= $_POST["comments"];
    $subject=  $_POST["subject"];
    $allSubjects=  join(",", $subject);

    $img= $_FILES["img"];
    // echo " $name  $email $city $gender $comments $allSubjects" ;
    // print_r($img);
    $photoName= $img["name"];
    $tmp_name= $img["tmp_name"];
    $size= $img["size"];
    $uploadFolder="./photo";
   
    $ex= pathinfo($photoName, PATHINFO_EXTENSION);
    $imgName="$name.$ex";
    // print_r($ex);
    move_uploaded_file($tmp_name, $uploadFolder."/".$imgName);
    //  $data="Name:$name Email:$email";
    $data="Name:$name";
    $data.="Email:$email";
    $data.="city:$city";
    $data.="gender:$gender";
    $data.="comments:$comments";
    $data.="allSubjects:$allSubjects";
    $data.="img:$imgName";
    file_put_contents("students.txt", $data, FILE_APPEND);
    echo "success";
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
         <div>
             <label for="name">Name</label>
             <input type="text" name="name" id="name">
         </div>  
         <div>
             <label for="email">Email</label>
             <input type="text" name="email" id="email">
         </div>  
         <div>
             <label for="city">City</label>
             <select id="city" name="city">
                 <option value="Dhaka">Dhaka</option>
                 <option value="Rajshahi">Rajshahi</option>
                 <option value="Khulna">Khulna</option>
                 <option value="Barisha">Barisha</option>
             </select>
         </div> 
         <div>
             <label for="gender">Gender</label>
              <input type="radio" name="gender" id="" value="Male"> Male
              <input type="radio" name="gender" id="" value="Female"> Female
         </div>

           <div>
             <label for="subject">Subject</label>
              <input type="checkbox" name="subject[]" id="" value="PHP"> PHP
              <input type="checkbox" name="subject[]" id="" value="Java"> Java
              <input type="checkbox" name="subject[]" id="" value="NT"> NT
              <input type="checkbox" name="subject[]" id="" value="DDD"> DDD
         </div>
         
          <div>
             <label for="comments">Comments</label>
             <textarea name="comments" id="comments"></textarea>
          </div> 

          <div>
              <label for="img">Img</label>
              <input type="file" name="img">
          </div>

         <div>
             <input type="submit" name="btn_submit">
         </div>
         
    </form>
</body>
</html>
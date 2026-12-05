<?php 
  $name="";
  $email= "";
  $city="";
  $gender= "";
  $address= "";
  $subjects=[];
  $error=[];

  $formSubmit= false;


if(isset($_POST["btn_submit"])){
  $name= trim($_POST["name"] ?? "") ;
  $email= trim($_POST["email"] ?? "")  ;
  $city= $_POST["city"] ?? "";
  $gender= $_POST["gender"] ?? "";
  $address= trim($_POST["address"] ?? "");
  $subjects= $_POST["subject"] ?? [];

  if(empty($name)){
    $error["name"]="Name is required";
  }else if(!preg_match("/^[a-zA-Z]{3,}$/", $name)){
     $error["name"]="Name must contain at list 3 latter";
  }

  if(empty($email)){
    $error["email"]="Email is required";
  }else if(!preg_match("/^[a-zA-Z0-9_]{3,}[@][a-z]{3,}[.][a-z]{2,}$/", $email)){
     $error["email"]="Invalid Email";
  }
  if(empty($city)){
    $error["city"]="Select a city ";
  }
  if(empty($gender)){
    $error["gender"]="Gender is required";
  }

  if(empty($address)){
    $error["address"]="Address is required";
  }
  if(count($subjects) < 2){
    $error["subject"]="Select at list Two subject ";
  }

  if(!count($error)){
   $formSubmit=true;
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
         .error{
            display: block;
            color: red;
         }
    </style>
</head>

<body>
    <?php if(!$formSubmit):?>
    <form action="" method="post">
        <div>
            <label for="name">Name</label>
               <input type="text" name="name" value="<?php echo $name ?? "" ?> ">
            <span class="error"> <?php echo  htmlspecialchars($error["name"] ?? "")  ?> </span>
        </div>
        <div>
            <label for="email">Email</label>
            <input type="text" name="email" value="<?php echo $email ?? "" ?> ">
            <span class="error"> <?php  echo htmlspecialchars( $error["email"] ?? "")  ?> </span>
        </div>
        <div>
            <label for="city">city</label>
            <select name="city" id="city">
                <option selected disabled >Select City</option>
                <option <?php echo $city== "Dhaka" ? "selected" :"" ?> value="Dhaka">Dhaka</option>
                <option  <?php echo $city== "Rajshai" ? "selected" :"" ?> value="Rajshahi">Rajshahi</option>
                <option  <?php echo $city== "Barishal" ? "selected" :"" ?> value="Barishal">Barishal</option>
                <option  <?php echo $city== "Khulna" ? "selected" :"" ?> value="Khulna">Khulna</option>
            </select>
            <span class="error"><?php  echo htmlspecialchars( $error["city"] ?? "" ) ?></span>
        </div>

        <div>
            <label for="gender">Gender</label>
            <input <?php echo $gender== "Male" ? "checked" :"" ?> type="radio" name="gender" value="Male"> Male
            <input <?php echo $gender== "Female" ? "checked" :"" ?> type="radio" name="gender" value="Female">Female
            <span class="error"><?php  echo htmlspecialchars( $error["gender"] ?? "")  ?></span>
        </div>

        <div>
            <label for="subject">Subject</label>
            <input  <?php echo in_array("PHP",  $subjects)? "checked" :"" ?> type="checkbox" name="subject[]" value="PHP"> PHP
            <input  <?php echo in_array("Javascript",  $subjects) ? "checked" :"" ?> type="checkbox" name="subject[]" value="Javascript"> Javascript
            <input  <?php echo in_array("Laravel",  $subjects)? "checked" :"" ?> type="checkbox" name="subject[]" value="Laravel"> Laravel
            <input  <?php echo in_array("React",  $subjects) ? "checked" :"" ?> type="checkbox" name="subject[]" value="React"> React

            <span class="error"><?php  echo htmlspecialchars( $error["subject"] ?? "" ) ?></span>
        </div>

        <div>
            <label for="address">Address</label>
            <textarea name="address" id="">
                 <?php echo $address ?? "" ?>
            </textarea>
            <span class="error"><?php  echo htmlspecialchars( $error["address"]  ?? "") ?></span>
        </div>

        <div>
             <input type="submit" name="btn_submit" value="Submit">
        </div>
    </form>
    <?php endif;
      if($formSubmit):
    ?>
      <h1>Name: <?php echo $name ?></h1>
      <h1>Email: <?php echo $email ?></h1>
      <h1>City: <?php echo $city ?></h1>
      <h1>Gender: <?php echo $gender ?></h1>
      <h1>Subjects: <?php echo join(",", $subjects) ?></h1>
      <h1>address: <?php echo $address ?></h1>

    <?php endif 
    
    
    
    ?>
</body>

</html>
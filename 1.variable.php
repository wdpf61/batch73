<?php
  //  comment
  // single line comment  
  # single line comment; 
  /*
    multi line comment;
    multi line comment;
    multi line comment;
  */
  //Data Types: Integer, Float, String, Boolean, NULL, Array, Object

  $name = "Hasan Ahmed";
  $age=24;
  $weight=60.5;
  $isStudent= true;
  $hasBike=null;
   // index array 
  $family=["Father", "Mother", "Brother", "Sister"];
  // echo  $family[2];

  //$address={city:"dhaka", po:"badda", dis:"Dhaka"}
  // associative array
  $address=["city"=>"Dhaka", "po"=>"badda", "dis"=>"Dhaka"];
  // echo  $address["po"];

  class Student{
      public $name;
      public $address;
      public function __construct($name, $address)
      {
        $this->name= $name;
        $this->address= $address;
      }
  }
  $student1= new Student("Monira", "Dhaka");
  // echo $student1->name;
  // echo $student1->address;


//  typeof in php var_dump()
  // var_dump($student1);
  // echo "<br>";
  // var_dump($name);
  //  echo "<br>";
  // var_dump($age);
  //  echo "<br>";
  // var_dump( $weight);
  //  echo "<br>";
  // var_dump($isStudent);
  //  echo "<br>";
  // var_dump( $family);
  //  echo "<br>";
  // var_dump($hasBike);

  // constant 
  define("Traning_Center", "Genuity IT");
  const PI= 3.1416;

  //  echo "<br>";
  // var_dump(Traning_Center);
  //    echo "<br>";
  // var_dump(PI);

  // type conversion; 
  $price= "500";
  $applePrice=55.66;
  $convertInt= (int)$price;
  $conapplePrice=(string) $applePrice;
  $convObject = (object) $address;
  // var_dump($address);
  // var_dump($convObject->city);
//  type juggling  
  $a= "55";
  $b= 10;
  print_r($a + $b);
  // string concatination
  $firstName= "Hasan";
  $lastName= "Mahmud";
  
  echo $firstName." ". $lastName;
  echo  "{$firstName} {$lastName}";
  echo  "$firstName $lastName";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>

    </style>
</head>
<body>
     <h1>Name: <?php echo $name;?></h1>
     <h1>Name: <?php echo $firstName." ". $lastName?></h1>
     <h1>Name <?php echo  "{$firstName} {$lastName}" ?></h1>
     <h1>Name <?php echo  "$firstName $lastName" ?></h1>

<script>

    // let a= "55";
    // let b= 10;

    // console.log(a - b);
    
</script>
</body>
</html>
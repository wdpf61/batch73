<?php
// CONDITIONAL STATEMENTS
// $marks=80;
// if($marks > 70){
//   echo "very good <br>";
// }
// $age= 10;
// if($age >= 18){
//   echo "You are eligible for vote <br>";
// }else{
//   echo "You are not eligible for vote <br>";
// }


$userName = "Rashed";
$password = "123456";

// if($userName == "Rashed" ){
//   if($password == "12345"){
//     echo "Welcome login success!";
//     echo "Access Grandted";
//   }else{
//     echo "Incorrect Password";
//   }
// }else{
//     echo "User Not Found";
// }


$day = "friday";

// switch($day){
//    case "thusday":
//      echo "Today is thusday";
//      break;

//     case "friday":
//      echo "Today is friday";
//      break;
//     case "saturday":
//      echo "Today is saturday";
//      break;

//     case "sunday":
//        echo "Today is sunday";
//       break;
//     case "monday":
//       echo "Today is monday";
//     break;

//     case "Tuesday":
//       echo "Today is Tuesday";
//     break;

//     default:
//       echo "Today is wednesday";

// }


// COMPOUND STATEMENTS 

// EMPTY STATEMENTS

// if(true){
//   ;
// }

//LOOPS 

for ($i = 1; $i <= 10; $i++) {
  echo "$i <br>";
}

$j = 11;
while ($j <= 20) {
  echo "$j <br>";
  $j++;
}

$k = 21;
do {
  echo "$k <br>";
  $k++;
} while ($k <= 30);

$students = ["Rahim", "Rashed", "Rabbi", "Emon", "Tanzim", "Fouzia"];
// echo $students[3];
// for($i=0; $i<count($students) ; $i++){
//    echo "{$students[$i]} <br>";
// }
// foreach($students as $abc){
//   echo "$abc";
// }

// Null Coalescing Operator
 $name=null;
 echo $name ?? "Guest";

// ternary operator

$isStudent = false;
echo $isStudent ? "Go to school" : "Go to work";


?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>

  <table border="1">
    <tr>
      <th>Id</th>
      <th>Name</th>
    </tr>
    <?php
    foreach ($students as $key => $student) {
      $key++;
      echo "
        <tr>
            <td>{$key}</td>
            <td>{$student}</td>
       </tr>
          ";
    }

    ?>

  </table>

</body>

</html>
<?php
//  arithmatic operators
$a= 5;
$b= 3;
$result= $a + $b;
$result = $a - $b;
$result = $a * $b;
$result = $a / $b;
$result = $a % $b;
$result = $a ** $b; // exponential / power


// assignment operator
$total = 100;
$total +=  10;  // 110
$total -= 20;   //90
$total *= 2;    // 180
$total /= 2;    //90
$total %= 4;    //2
$total **= 2;   //4

// echo $total;

// comparison operator
$c=15;
$d= 10;
$com = $c > $d;
$com = $c < $d;

$com= "10" == 10;
$com= "10" != 10;

$com= "10" === 10;
$com= "10" !== 10;

$com = 150 >= 200;
$com = 150 <= 200;

// var_dump($com);

// logical operator

$hasCar= true;
$hasLicense= true;
// if($hasCar && $hasLicense){
//   echo "You can drive  car";
// }else{
//      echo "You can not drive car";
// }

// if($hasCar || $hasLicense){
//    echo "You can  ride a car";
// }else{
//     echo "You can not ride a car";
// }

// increment operator

$price = 200;
$modPrice = $price++;
// post increament
echo $price;
echo "<br>";
echo $modPrice;
echo "<br>";

// pro increament
$price2=200;
$modPrice2= ++$price2;
echo $price2;
echo "<br>";

$abc= 10;
echo $abc++;  // 10
echo "<br>";
echo ++$abc;  // 12
echo "<br>";
echo --$abc;  //11
echo "<br>";
echo $abc--;  //11
echo "<br>";
echo $abc;
// concat operator {.}
$greet="Hello";
$name= "Rashed";

echo "{$greet} {$name} <br>";
echo $greet." Hasib";

?>
<?php
// date_default_timezone_set("Asia/Dhaka");

//Format	Example
// d	day
// m	month	
// Y	4 digit year 
// y	2 digit year
// H	24 Hour	
// h	12 Hour	
// i	Minute	
// s	Second	
// a	am/pm	
// A	AM/PM	
// l	Full day name	Monday
// D	Short day name	Mon
// F	Full month name	November
// M	Short month name	Nov

// 2. Current Date & Time
echo "<h3>Current Date & Time</h3>";

// echo date("d-m-y H:i:s") . "<br>";
// echo date("h:i:s A") . "<br>";
// echo date("Y-m-d H:i:s") . "<br>";


// // 3. DateTime Object
$date = new DateTime();
// echo "<h3>DateTime</h3>";
// echo $date->format("d-m-Y H:i:s") . "<br>";


// // 4. Add & Subtract Date
// $today = new DateTime();

// $future = (clone $today)->modify("+10 days");
// $past = (clone $today)->modify("-5 days");

// // echo "<h3>Add & Subtract</h3>";
// echo "After 10 Days: " . $future->format("Y-m-d") . "<br>";
// echo "5 Days Ago: " . $past->format("Y-m-d") . "<br>";


// // 5. Date Difference
$start = new DateTime("2023-01-01");
$end = new DateTime();

$diff = $start->diff($end);

// echo "<h3>Date Difference</h3>";
// echo $diff->days . " Days<br>";
// echo $diff->m . " Months<br>";
// echo $diff->y . " Years<br>";


// // 6. strtotime()
// echo "<h3>strtotime()</h3>";

// echo date("Y-m-d", strtotime("+7 days")) . "<br>";
// echo date("Y-m-d", strtotime("-1 month")) . "<br>";


// // 7. Check Valid Date
// echo "<h3>checkdate()</h3>";

// var_dump(checkdate(2, 29, 2024)); // true
// // echo "<br>";
// var_dump(checkdate(2, 30, 2024)); // false


// // 8. Age Calculator
// echo "<h3>Age Calculator</h3>";

// $dob = new DateTime("2000-05-15");
// $age = $dob->diff(new DateTime());
// echo "Age: " . $age->y . " Years, ";
// echo $age->m . " Months, ";
// echo $age->d . " Days";

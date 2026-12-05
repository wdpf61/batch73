<?php
/*
 * PHP FUNCTIONS AND ARRAYS - CLASS DEMO
 * Save as php_functions_arrays_class.php
 * XAMPP: C:\xampp\htdocs\php-class\
 * URL: http://localhost/php-class/php_functions_arrays_class.php
 * PHP 8+ recommended.
 */
error_reporting(E_ALL);
ini_set('display_errors', '1');

function h(mixed $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function section(string $title): void { echo "<hr><h2>".h($title)."</h2>"; }
function showValue(string $label, mixed $value): void {
    echo "<p><strong>".h($label)."</strong></p><pre>".h(print_r($value, true))."</pre>";
}

echo "<!doctype html><html lang='en'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width,initial-scale=1'>";
echo "<title>PHP Functions and Arrays</title><style>
body{font:16px/1.6 Arial;max-width:1000px;margin:28px auto;padding:0 18px;color:#222}
h1{color:#563d7c}h2{color:#245b86;border-bottom:1px solid #ddd;padding-bottom:6px}
pre{background:#f4f4f4;padding:12px;border-radius:6px;overflow:auto}
.note{background:#fff8dc;border-left:4px solid #e0ad26;padding:12px}
table{border-collapse:collapse;width:100%}td,th{border:1px solid #ddd;padding:8px;text-align:left}
</style></head><body><h1>PHP Functions and Arrays – Class Demo</h1>";
echo "<p>আজকের Functions ও Arrays-এর সব Topic-এর runnable examples.</p>";

/* 1. Introduction  2. Defining  3. Calling  4. Parameters  5. Arguments */
section("1–5. Introduction, Defining and Calling Functions; Parameters and Arguments");
function sayHello(): void { echo "<p>Hello students! Welcome to PHP Functions.</p>"; }
sayHello(); // Calling the function.

function greetStudent(string $name, int $age): void {
    echo "<p>Hello ".h($name).", age: ".h($age)."</p>";
}
greetStudent("Rahim", 20); // Arguments are passed into parameters.

/* 6. Default parameters  7. Return values */
section("6–7. Default Parameters and Return Values");
function welcome(string $name, string $course = "PHP"): string {
    return "Welcome $name to $course course.";
}
echo "<p>".h(welcome("Karim"))."</p>";
echo "<p>".h(welcome("Nadia", "Laravel"))."</p>";
function addNumbers(int $a, int $b): int { return $a + $b; }
showValue("10 + 20 returned from function", addNumbers(10, 20));

/* 8. Scope  9. Global  10. Static */
section("8–10. Variable Scope, Global Variables and Static Variables");
$schoolName = "ABC School";
function localScopeDemo(): void {
    $message = "I am local; available only inside this function.";
    echo "<p>".h($message)."</p>";
}
localScopeDemo();

function globalScopeDemo(): void {
    global $schoolName;
    echo "<p>Using global keyword: ".h($schoolName)."</p>";
}
globalScopeDemo();

function globalArrayDemo(): void {
    echo "<p>Using $GLOBALS: ".h($GLOBALS["schoolName"])."</p>";
}
globalArrayDemo();

function visitCounter(): int {
    static $count = 0;
    return ++$count;
}
echo "<p>Static counter: ".h(visitCounter()).", ".h(visitCounter()).", ".h(visitCounter())."</p>";

/* 11. Anonymous */
section("11. Anonymous Functions");
$makeGreeting = function(string $name): string {
    return "Hello $name! I am an anonymous function.";
};
echo "<p>".h($makeGreeting("Sadia"))."</p>";

/* 12. Arrow */
section("12. Arrow Functions");
$multiply = fn(int $a, int $b): int => $a * $b;
echo "<p>6 × 7 = ".h($multiply(6, 7))."</p>";
$taxRate = 0.15;
$addTax = fn(float $price): float => $price + ($price * $taxRate);
echo "<p>1000 with 15% tax = ".h(number_format($addTax(1000), 2))."</p>";
echo "<p class='note'>Arrow function uses fn; its expression result is returned automatically. Outer variables are captured by value.</p>";

/* 13. Callback */
section("13. Callback Functions");
function processNumber(int $number, callable $callback): mixed { return $callback($number); }
$double = fn(int $n): int => $n * 2;
showValue("Callback: processNumber(8, double)", processNumber(8, $double));
showValue("Callback passed to array_map()", array_map(fn($n) => $n * 2, [1,2,3,4]));

/* 14. Recursive */
section("14. Recursive Functions");
function factorial(int $n): int {
    if ($n <= 1) return 1; // Base case stops recursion.
    return $n * factorial($n - 1);
}
showValue("Factorial of 5", factorial(5));
echo "<p class='note'>A recursive function calls itself. Always provide a base case to stop it.</p>";

/* 15. Variable functions */
section("15. Variable Functions");
function sayGoodMorning(string $name): string { return "Good morning, $name!"; }
$functionName = "sayGoodMorning";
echo "<p>".h($functionName("Rahim"))."</p>";

/* 16. Pass by value */
section("16. Passing Arguments by Value");
function increaseByValue(int $number): void { $number += 10; echo "<p>Inside: ".h($number)."</p>"; }
$original = 5;
increaseByValue($original);
echo "<p>Outside (original remains): ".h($original)."</p>";

/* 17. Pass by reference */
section("17. Passing Arguments by Reference");
function increaseByReference(int &$number): void { $number += 10; }
$originalReference = 5;
increaseByReference($originalReference);
echo "<p>Original after reference call: ".h($originalReference)."</p>";

/* 18–22. Arrays */
section("18–22. Arrays: Introduction, Indexed, Associative, Multidimensional and Creation");
$fruits = ["Apple", "Banana", "Mango"]; // Indexed array.
$colors = array("Red", "Green", "Blue"); // array() syntax.
$student = ["name"=>"Nadia", "age"=>21, "department"=>"Computer Technology"]; // Associative.
$students = [
    ["name"=>"Rahim", "marks"=>85],
    ["name"=>"Karim", "marks"=>72],
    ["name"=>"Nadia", "marks"=>91]
]; // Multidimensional array.
showValue("Indexed array", $fruits);
showValue("Array created with array()", $colors);
showValue("Associative array", $student);
showValue("Multidimensional array", $students);

/* 23. Access */
section("23. Accessing Array Elements");
echo "<p>First fruit: ".h($fruits[0])."</p>";
echo "<p>Student name: ".h($student["name"])."</p>";
echo "<p>Second student's marks: ".h($students[1]["marks"])."</p>";

/* 24. Add/remove */
section("24. Adding and Removing Elements");
$tools = ["Keyboard", "Mouse"];
$tools[] = "Monitor";
$tools["extra"] = "Webcam";
showValue("After adding elements", $tools);
unset($tools[1]);
showValue("After unset key 1", $tools);
array_pop($tools);
showValue("After array_pop()", $tools);
array_shift($tools);
showValue("After array_shift()", $tools);
array_unshift($tools, "Laptop");
showValue("After array_unshift()", $tools);

/* 25. Iterate */
section("25. Array Iteration");
echo "<h3>foreach values</h3><ul>";
foreach ($fruits as $fruit) echo "<li>".h($fruit)."</li>";
echo "</ul><h3>foreach key and value</h3><ul>";
foreach ($student as $key=>$value) echo "<li>".h($key).": ".h($value)."</li>";
echo "</ul><h3>for loop</h3><p>";
for ($i=0; $i<count($fruits); $i++) echo h($fruits[$i])." ";
echo "</p>";

/* 26. Sort */
section("26. Sorting Arrays");
$numbers = [40,10,30,20];
sort($numbers); showValue("sort() ascending", $numbers);
rsort($numbers); showValue("rsort() descending", $numbers);
$marks = ["Rahim"=>85, "Karim"=>72, "Nadia"=>91];
asort($marks); showValue("asort() by value ascending", $marks);
arsort($marks); showValue("arsort() by value descending", $marks);
ksort($marks); showValue("ksort() by key ascending", $marks);
krsort($marks); showValue("krsort() by key descending", $marks);

/* 27. Search */
section("27. Searching Arrays");
$searchFruits = ["Apple","Banana","Mango","Orange"];
showValue("in_array('Mango')", in_array("Mango", $searchFruits, true));
showValue("array_search('Banana') returns key", array_search("Banana", $searchFruits, true));
showValue("array_key_exists('name')", array_key_exists("name", $student));

/* 28. Array functions */
section("28. Array Functions");
$sample = [10,20,30];
showValue("count()", count($sample));

$pushDemo = [1,2]; array_push($pushDemo, 3,4);
showValue("array_push()", $pushDemo);

$popDemo = [1,2,3]; $removed = array_pop($popDemo);
showValue("array_pop() removed value", $removed);
showValue("array_pop() remaining array", $popDemo);

showValue("array_merge()", array_merge(["A","B"], ["C","D"]));

$sliceSource = ["Red","Green","Blue","Yellow"];
showValue("array_slice() extracted portion", array_slice($sliceSource, 1, 2));
showValue("Original remains unchanged", $sliceSource);

$spliceSource = ["Red","Green","Blue","Yellow"];
$removedItems = array_splice($spliceSource, 1, 2, ["Black","White"]);
showValue("array_splice() removed items", $removedItems);
showValue("array_splice() changed original", $spliceSource);

$person = ["name"=>"Rahim","age"=>20,"city"=>"Dhaka"];
showValue("array_keys()", array_keys($person));
showValue("array_values()", array_values($person));
showValue("in_array(20)", in_array(20, $person, true));

$prices = [100,200,300];
showValue("array_map() - add 15% to each price", array_map(fn($p)=>$p*1.15, $prices));

$allMarks = [35,60,78,90,42];
showValue("array_filter() - marks >= 40", array_filter($allMarks, fn($m)=>$m>=40));

$cartPrices = [100,250,50];
$cartTotal = array_reduce($cartPrices, fn($carry,$price)=>$carry+$price, 0);
showValue("array_reduce() - total cart price", $cartTotal);

echo "<p class='note'><strong>Remember:</strong><br>
array_slice() extracts a portion and does not modify the original array.<br>
array_splice() removes/replaces a portion and modifies the original array.<br>
array_map() transforms items; array_filter() selects matching items; array_reduce() combines items into one result.</p>";

/* Mini project example */
section("Mini Practical: Student Marks Report");
$classStudents = [
    ["name"=>"Rahim","marks"=>85],
    ["name"=>"Karim","marks"=>38],
    ["name"=>"Nadia","marks"=>92],
    ["name"=>"Sadia","marks"=>67]
];
$passed = array_filter($classStudents, fn($s)=>$s["marks"]>=40);
$total = array_reduce($classStudents, fn($sum,$s)=>$sum+$s["marks"], 0);
$average = $total / count($classStudents);

echo "<table><tr><th>Student</th><th>Marks</th><th>Status</th></tr>";
foreach ($classStudents as $s) {
    $status = $s["marks"] >= 40 ? "Pass" : "Fail";
    echo "<tr><td>".h($s["name"])."</td><td>".h($s["marks"])."</td><td>".h($status)."</td></tr>";
}
echo "</table>";
echo "<p>Total students: ".h(count($classStudents))."</p>";
echo "<p>Passed students: ".h(count($passed))."</p>";
echo "<p>Total marks: ".h($total)."</p>";
echo "<p>Average marks: ".h(number_format($average,2))."</p>";

section("Class Practice Tasks");
echo "<ol>
<li>Create a function to calculate the area of a rectangle.</li>
<li>Create a function with a default country parameter.</li>
<li>Use recursion to calculate the sum from 1 to 5.</li>
<li>Create an associative array for a product: name, price, quantity.</li>
<li>Use foreach to display all products.</li>
<li>Sort five student marks from highest to lowest.</li>
<li>Use array_filter() to find students who passed.</li>
<li>Use array_reduce() to calculate a shopping cart total.</li>
</ol>";
echo "<p><strong>End of Functions and Arrays Class Demo.</strong></p></body></html>";

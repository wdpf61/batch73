<?php
/*
|--------------------------------------------------------------------------
| PHP BASICS - ONE FILE CLASS DEMO
|--------------------------------------------------------------------------
| Save as: php_basics.php
| Run with XAMPP:
|   1. Put this file inside C:\xampp\htdocs\php-class\
|   2. Start Apache from XAMPP Control Panel.
|   3. Open http://localhost/php-class/php_basics.php
|
| This file demonstrates the PHP topics from today's class.
| PHP version: PHP 8+ recommended.
*/

error_reporting(E_ALL);
ini_set('display_errors', '1');

function section(string $title): void
{
    echo "<hr><h2>" . htmlspecialchars($title) . "</h2>";
}

function showValue(string $label, mixed $value): void
{
    echo "<p><strong>" . htmlspecialchars($label) . ":</strong> ";
    if (is_bool($value)) {
        echo $value ? "true" : "false";
    } elseif ($value === null) {
        echo "NULL";
    } elseif (is_array($value) || is_object($value)) {
        echo "<pre>" . htmlspecialchars(print_r($value, true)) . "</pre>";
    } else {
        echo htmlspecialchars((string) $value);
    }
    echo "</p>";
}

echo "<!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>PHP Basics Class Demo</title>";
echo "<style>
    body{font-family:Arial,sans-serif;max-width:950px;margin:30px auto;padding:0 18px;line-height:1.6;color:#222}
    h1{color:#563d7c} h2{color:#245b86;border-bottom:1px solid #ddd;padding-bottom:6px}
    pre{background:#f4f4f4;padding:12px;overflow:auto;border-radius:6px}
    .note{background:#fff8dc;padding:12px;border-left:4px solid #e0ad26}
</style></head><body>";

echo "<h1>PHP Basics – Class Demonstration</h1>";
echo "<p>এই পেজের প্রতিটি Section-এ PHP-এর একটি বা একাধিক Topic-এর Example আছে।</p>";

/* 1. PHP VARIABLES */
section("1. PHP Variables");
$name = "Rahim";
$age = 20;
$city = "Dhaka";
showValue("Student name", $name);
showValue("Age", $age);
showValue("City", $city);
// PHP variable starts with $, and variable names are case-sensitive.

/* 2. CONSTANTS */
section("2. Constants");
define("INSTITUTE_NAME", "ABC Training Institute");
const COURSE_NAME = "PHP Programming";
showValue("Institute", INSTITUTE_NAME);
showValue("Course", COURSE_NAME);
// A constant does not use $ and cannot be reassigned.

/* 3–10. DATA TYPES */
section("3–10. Data Types: Integer, Float, String, Boolean, NULL, Array, Object");
$studentAge = 20;                   // Integer
$price = 199.99;                    // Float
$studentName = "Karim";             // String
$isEnrolled = true;                 // Boolean
$middleName = null;                 // NULL
$subjects = ["PHP", "HTML", "CSS"]; // Indexed array

class Student
{
    public string $name;
    public int $age;

    public function __construct(string $name, int $age)
    {
        $this->name = $name;
        $this->age = $age;
    }

    public function introduce(): string
    {
        return "My name is {$this->name} and I am {$this->age} years old.";
    }
}

$student = new Student("Nadia", 21); // Object

showValue("Integer", $studentAge);
showValue("Float", $price);
showValue("String", $studentName);
showValue("Boolean", $isEnrolled);
showValue("NULL", $middleName);
showValue("Array", $subjects);
showValue("Object properties", $student);
showValue("Object method", $student->introduce());

echo "<p><strong>Data type checking:</strong></p>";
echo "<pre>";
var_dump($studentAge, $price, $studentName, $isEnrolled, $middleName, $subjects, $student);
echo "</pre>";

/* 11. TYPE CONVERSION */
section("11. Type Conversion (Explicit Casting)");
$numberText = "25";
$convertedInteger = (int) $numberText;
$decimalText = "45.75";
$convertedFloat = (float) $decimalText;
$number = 100;
$convertedString = (string) $number;

showValue("Original string", $numberText);
showValue("String converted to integer", $convertedInteger);
showValue("String converted to float", $convertedFloat);
showValue("Integer converted to string", $convertedString);
echo "<p>Use var_dump() to inspect both value and type:</p><pre>";
var_dump($numberText, $convertedInteger, $convertedFloat, $convertedString);
echo "</pre>";

/* 12. TYPE JUGGLING */
section("12. Type Juggling (Automatic Type Conversion)");
$a = "10";
$b = 5;
$result = $a + $b; // PHP converts numeric string "10" to a number for this operation.
showValue('"10" + 5', $result);
echo "<p><code>var_dump($result)</code>:</p><pre>";
var_dump($result);
echo "</pre>";
echo "<p class='note'>Teaching note: Type conversion is explicit (you cast it); type juggling is automatic (PHP does it during an operation).</p>";

/* 13–19. OPERATORS */
section("13–19. Operators");

/* 14. Arithmetic operators */
echo "<h3>14. Arithmetic Operators</h3>";
$x = 10;
$y = 3;
showValue("10 + 3", $x + $y);
showValue("10 - 3", $x - $y);
showValue("10 * 3", $x * $y);
showValue("10 / 3", $x / $y);
showValue("10 % 3 (remainder)", $x % $y);
showValue("10 ** 3 (power)", $x ** $y);

/* 15. Assignment operators */
echo "<h3>15. Assignment Operators</h3>";
$total = 10;
$total += 5; // same as $total = $total + 5
showValue("After total += 5", $total);
$total -= 2;
showValue("After total -= 2", $total);
$total *= 2;
showValue("After total *= 2", $total);
$total /= 2;
showValue("After total /= 2", $total);

/* 16. Comparison operators */
echo "<h3>16. Comparison Operators</h3>";
$p = 10;
$q = "10";
showValue("10 == '10' (loose equality)", $p == $q);
showValue("10 === '10' (same value and type)", $p === $q);
showValue("10 != 5", $p != 5);
showValue("10 > 5", $p > 5);
showValue("10 < 5", $p < 5);
showValue("10 >= 10", $p >= 10);

/* 17. Logical operators */
echo "<h3>17. Logical Operators</h3>";
$hasId = true;
$hasPaid = false;
showValue("hasId AND hasPaid", $hasId && $hasPaid);
showValue("hasId OR hasPaid", $hasId || $hasPaid);
showValue("NOT hasId", !$hasId);

/* 18. Increment and decrement */
echo "<h3>18. Increment and Decrement</h3>";
$count = 5;
showValue("Initial count", $count);
$count++;
showValue("After count++", $count);
$count--;
showValue("After count--", $count);

/* 19. String operators */
echo "<h3>19. String Operators</h3>";
$firstName = "Abdul";
$lastName = "Karim";
$fullName = $firstName . " " . $lastName; // Concatenation
showValue("Using dot (.) concatenation", $fullName);
$message = "Hello";
$message .= " PHP"; // Concatenate and assign
showValue("Using .= operator", $message);

/* 20. CONDITIONAL STATEMENTS */
section("20. Conditional Statements");

/* if */
echo "<h3>if</h3>";
$marks = 85;
if ($marks >= 80) {
    echo "<p>Excellent result!</p>";
}

/* if...else */
echo "<h3>if...else</h3>";
$ageForVote = 19;
if ($ageForVote >= 18) {
    echo "<p>Eligible to vote.</p>";
} else {
    echo "<p>Not eligible to vote.</p>";
}

/* elseif */
echo "<h3>elseif</h3>";
$gradeMarks = 76;
if ($gradeMarks >= 80) {
    $grade = "A+";
} elseif ($gradeMarks >= 70) {
    $grade = "A";
} elseif ($gradeMarks >= 60) {
    $grade = "A-";
} else {
    $grade = "Needs improvement";
}
showValue("Grade", $grade);

/* switch */
echo "<h3>switch</h3>";
$dayNumber = 2;
switch ($dayNumber) {
    case 1:
        $dayName = "Sunday";
        break;
    case 2:
        $dayName = "Monday";
        break;
    case 3:
        $dayName = "Tuesday";
        break;
    default:
        $dayName = "Unknown day";
}
showValue("Day", $dayName);

/* 21. COMPOUND STATEMENTS */
section("21. Compound Statements");
$loggedIn = true;
if ($loggedIn) {
    // The braces make these multiple statements one compound statement/block.
    $dashboardMessage = "Welcome back!";
    $dashboardAccess = "Dashboard access granted.";
    echo "<p>$dashboardMessage</p>";
    echo "<p>$dashboardAccess</p>";
}

/* 22. EMPTY STATEMENTS */
section("22. Empty Statements");
$emptyDemo = 3;
if ($emptyDemo > 0) {
    ; // An empty statement: it does nothing. Shown only for teaching.
}
echo "<p>The empty statement (;) performs no action. Avoid unnecessary empty statements in real code.</p>";

/* 23. LOOPS */
section("23. Loops");

/* for */
echo "<h3>for loop</h3><p>";
for ($i = 1; $i <= 5; $i++) {
    echo $i . " ";
}
echo "</p>";

/* while */
echo "<h3>while loop</h3><p>";
$j = 1;
while ($j <= 5) {
    echo $j . " ";
    $j++;
}
echo "</p>";

/* do...while */
echo "<h3>do...while loop</h3><p>";
$k = 1;
do {
    echo $k . " ";
    $k++;
} while ($k <= 5);
echo "</p>";

/* foreach */
echo "<h3>foreach loop</h3><ul>";
$studentList = ["Rahim", "Karim", "Nadia"];
foreach ($studentList as $oneStudent) {
    echo "<li>" . htmlspecialchars($oneStudent) . "</li>";
}
echo "</ul>";



/* 24. BREAK AND CONTINUE */
section("24. Break and Continue");

echo "<h3>break</h3><p>";
for ($n = 1; $n <= 10; $n++) {
    if ($n === 5) {
        break; // Stops the loop completely.
    }
    echo $n . " ";
}
echo "</p>";

echo "<h3>continue</h3><p>";
for ($n = 1; $n <= 5; $n++) {
    if ($n === 3) {
        continue; // Skips this iteration and moves to the next one.
    }
    echo $n . " ";
}
echo "</p>";

/* 25. FUNCTIONS */
section("25. Functions");
function calculateTotal(float $price, int $quantity = 1): float
{
    return $price * $quantity;
}

$orderTotal = calculateTotal(150.50, 3);
showValue("Order total", $orderTotal);

function greet(string $personName): string
{
    return "Hello, " . $personName . "!";
}
showValue("Function with parameter and return", greet("Rahim"));

/* 26. INCLUDE AND REQUIRE */
section("26. Include and Require");
echo "<p><strong>include</strong> and <strong>require</strong> reuse code from another PHP file.</p>";
echo "<p>For a real demonstration, create these two files in the same folder as this file:</p>";
echo "<pre>header.php:\n&lt;?php echo '&lt;h3&gt;Welcome to my website&lt;/h3&gt;'; ?&gt;\n\n";
echo "footer.php:\n&lt;?php echo '&lt;p&gt;Copyright 2026&lt;/p&gt;'; ?&gt;</pre>";

$headerFile = __DIR__ . "/header.php";
$footerFile = __DIR__ . "/footer.php";

if (file_exists($headerFile)) {
    include $headerFile;
} else {
    echo "<p class='note'>header.php পাওয়া যায়নি। উপরের example অনুযায়ী file তৈরি করলে include কাজ করবে।</p>";
}

if (file_exists($footerFile)) {
    require $footerFile;
} else {
    echo "<p class='note'>footer.php পাওয়া যায়নি। উপরের example অনুযায়ী file তৈরি করলে require কাজ করবে।</p>";
}

echo "<p class='note'>Difference: include file না পেলে warning দিয়ে script চলতে পারে; require file না পেলে fatal error দিয়ে script বন্ধ হয়. তাই এই demo-তে file আছে কি না আগে check করা হয়েছে।</p>";

/* 27. PHP SUPERGLOBALS */
section("27. PHP Superglobals");
echo "<p>Superglobals হলো PHP-এর predefined variables, যেগুলো function-এর ভেতর থেকেও access করা যায়।</p>";

echo "<h3>\\$_SERVER</h3>";
showValue("Request method", $_SERVER["REQUEST_METHOD"] ?? "Unknown");
showValue("PHP file name", $_SERVER["PHP_SELF"] ?? "Unknown");

echo "<h3>\\$_GET</h3>";
echo "<p>URL-এ লিখে পরীক্ষা করো: <code>?name=Rahim</code></p>";
showValue("GET name", $_GET["name"] ?? "No name provided");

echo "<h3>\\$_POST</h3>";
echo "<form method='post'>";
echo "<label>Enter your name: <input type='text' name='student_name'></label> ";
echo "<button type='submit'>Submit POST</button>";
echo "</form>";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $postedName = $_POST["student_name"] ?? "";
    showValue("POST name", $postedName);
}

echo "<h3>\\$_REQUEST</h3>";
showValue("REQUEST name", $_REQUEST["name"] ?? $_REQUEST["student_name"] ?? "No value");

echo "<h3>\\$_FILES</h3>";
echo "<p>File upload information is available in \\$_FILES when a form uses method='post' and enctype='multipart/form-data'.</p>";

echo "<h3>\\$_COOKIE</h3>";
showValue("Demo cookie", $_COOKIE["class_demo"] ?? "Cookie not set");

/* Set a short-lived demo cookie for the next page request. */
if (!headers_sent() && !isset($_COOKIE["class_demo"])) {
    setcookie("class_demo", "PHP Class", time() + 3600, "/");
    echo "<p>Demo cookie set. Refresh the page to see it above.</p>";
}

echo "<h3>\\$_SESSION</h3>";
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}
if (session_status() === PHP_SESSION_ACTIVE) {
    $_SESSION["course"] = "PHP Programming";
    showValue("Session course", $_SESSION["course"]);
}

echo "<h3>\\$_ENV and $GLOBALS</h3>";
showValue("Example global variable", $GLOBALS["name"] ?? "The variable is not global in this scope");
echo "<p>\\$_ENV contains environment variables when configured and available.</p>";

echo "<hr><h2>Class Recap</h2>";
echo "<p>আজকের Demo শেষ। শিক্ষার্থীদের প্রতিটি Section-এর code পরিবর্তন করে Output কীভাবে বদলায় তা পরীক্ষা করতে বলো।</p>";
echo "</body></html>";

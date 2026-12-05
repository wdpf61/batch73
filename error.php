
<?php

// DISPLAY ALL ERRORS
ini_set("display_errors", 1);
error_reporting(E_ALL);


// 1. NOTICE / WARNING EXAMPLE
echo "<h3>1. Undefined Variable</h3>";

$name = "Rahim";
echo $name;


// 2. WARNING EXAMPLE
echo "<h3>2. Missing File</h3>";

include("missing.php");


// 3. USER WARNING EXAMPLE
echo "<h3>3. User Warning</h3>";

$age = 15;

if ($age < 18) {
    trigger_error(
        "Age must be 18 or above",
        E_USER_WARNING
    );
}


// 4. DEPRECATED EXAMPLE (PHP 8.1+)
echo "<h3>4. Deprecated Example</h3>";

$value = null;
strlen($value);


// 5. FATAL ERROR EXAMPLE
// Uncomment to test. It stops execution.

// helloWorld();


// 6. PARSE ERROR EXAMPLE
// Test separately because invalid syntax
// prevents the file from executing.

// echo "Hello"


// 7. ERROR CONSTANTS
echo "<h3>7. Error Reporting</h3>";

echo E_ALL;

?>

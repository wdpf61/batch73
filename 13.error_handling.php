<?php
// 1. Show all errors (development only)

ini_set('display_errors', 1);
error_reporting(E_ALL);

// 2. Save errors in a log file
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error.txt');
// error_log('Test error message');

// 3. Common error types
// E_ERROR          = Fatal error
// E_WARNING        = Warning
// E_NOTICE         = Notice
// E_PARSE          = Syntax error
// E_USER_WARNING   = Custom warning
// E_ALL            = All reportable errors

// 4. Create a custom error
// trigger_error('Something went wrong', E_USER_WARNING);

// 5. Handle exceptions using try-catch-finally
// function divide($a, $b)
// {
//     if ($b == 0) {
//         throw new Exception('Cannot divide by zero');
//     }
//     return $a / $b;
// }

// try {
//     echo divide(10, 0);
// } catch (Throwable $e) {
//     // getMessage() returns the error message
//     echo 'Error: ' . $e->getMessage();
//     error_log($e->getMessage());
// } finally {
//     // Runs whether an exception occurs or not
//     echo '<br>Finished';
// }

// // 6. Stop script execution
// die('Application stopped');
// exit;


// // Remember:
// // error_reporting()       = Choose which errors to report
// // error_log()             = Save error message in a log
// // trigger_error()         = Create a custom PHP error
// // try / catch             = Handle exceptions and errors
// // throw                   = Throw an exception
// // Throwable               = Parent interface of Error and Exception
// // Production: hide errors from visitors; log them instead.


// echo $name;          // Undefined variable
// require("abc.php");     // Undefined variable
// hello();             // Function does not exist

// echo "Hello"
// echo "World";


// function add(int $a) {
//     echo $a;
// }
// add("hello");

// try{
//   echo intdiv(10, 0);
// }catch(Throwable $th){
//    echo $th->getMessage();
// }



// // trigger_error("Something went wrong", E_USER_WARNING);
// // throw new Exception("Invalid operation");

// function age($age) {
//     if ($age < 0) {
//         throw new InvalidArgumentException("Invalid age");
//     }
// }

// try{
//   age(-5);
// }catch(Throwable $th){
//  echo $th->getMessage();
// }




?>
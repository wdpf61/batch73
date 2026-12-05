<?php
// session_start();

// 1. $GLOBALS
// echo "<h2>1. GLOBALS</h2>";

// echo "<pre>";
// print_r($GLOBALS);
// echo "</pre>";



// $name = "Rahim";
// $age = "24";
// $address = "Dhaka";

// function showName() {
//     echo $GLOBALS['name'];
//     // global $name;
//     // echo $name;

//     // print_r($GLOBALS);
// }


// showName();
// // 2. $_SERVER
// echo "<h2>2. SERVER</h2>";

// echo "PHP File Name: " . $_SERVER['PHP_SELF'] . "<br>";
// echo "Server Name: " . $_SERVER['SERVER_NAME'] . "<br>";
// echo "Server Software: " . $_SERVER['SERVER_SOFTWARE'] . "<br>";
// echo "Request Method: " . $_SERVER['REQUEST_METHOD'] . "<br>";


// // 3. $_GET
// echo "<h2>3. GET</h2>";

// if (isset($_GET['student'])) {
//     echo "Student Name: " . htmlspecialchars($_GET['student']);
// } else {
//     echo '<a href="?student=Karim">Send GET Data</a>';
// }


// // 4. $_POST
// echo "<h2>4. POST</h2>";

// if ($_SERVER['REQUEST_METHOD'] == 'POST') {
//     $student = $_POST['student'] ?? '';
//     echo "Student Name: " . htmlspecialchars($student);
// }
// 
?>

// <form method="POST">
    // <input type="text" name="student"
        // placeholder="Enter student name">
    // <button type="submit">Submit POST</button>
    // </form>

// <?php
    // // 5. $_REQUEST
    // echo "<h2>5. REQUEST</h2>";

    // echo "Student: " .
    //      htmlspecialchars($_REQUEST['student'] ?? 'No data');


    // // 6. $_FILES
    // echo "<h2>6. FILES</h2>";
    // 
    ?>

// <form method="POST" enctype="multipart/form-data">
    // <input type="file" name="myfile">
    // <button type="submit">Upload File</button>
    // </form>

// <?php
    // if (isset($_FILES['myfile']) &&
    //     $_FILES['myfile']['error'] == 0) {

    //     echo "File Name: " . htmlspecialchars($_FILES['myfile']['name']);
    //     echo "<br>File Size: " . $_FILES['myfile']['size'];
    //     echo "<br>Temporary Location: " . $_FILES['myfile']['tmp_name'];

    //     // This is only a demonstration.
    //     // Validate file type and size before moving uploaded files.
    // }


    // // 7. $_ENV
    // echo "<h2>7. ENV</h2>";

    // echo "Environment Path: " .
    //      htmlspecialchars($_ENV['PATH'] ?? 'Not available');


    // // 8. $_COOKIE
    // echo "<h2>8. COOKIE</h2>";

    // setcookie("student", "Rahim", time() + 3600, "/");

    // echo "Cookie: " .
    //      htmlspecialchars($_COOKIE['student'] ?? 'Available next request');


    // // 9. $_SESSION
    // echo "<h2>9. SESSION</h2>";

    // $_SESSION['student'] = "Rahim";

    // echo "Session Student: " . $_SESSION['student'];

    ?>
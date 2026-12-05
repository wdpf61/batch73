<?php
$db = new mysqli("127.0.0.1", "root", "", "ems");
if (isset($_GET["department_id"])) {
    $id = $_GET["department_id"];
    $db->query("delete from department where id=$id");
    echo "deleted successfully";
}
if (isset($_POST["btn_employee_submit"])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $salary = $_POST["salary"];
    $department_id = $_POST["department_id"];
    $db->query("call createEmployee('$name', '$email', '$salary', '$department_id')");
    echo "saved successfully";
}
if (isset($_POST["btn_department_submit"])) {
    $name = $_POST["name"];
    $location = $_POST["location"];
    $db->query("insert into department(name , location) values('$name', '$location')");
    echo "saved successfully";
}


//  create view employeeView as
//  select e.name,e.email ,e.salary ,d.name department from employee e 
//  join department d on d.id = e.department_id
//  where e.salary > 50000;


// DELIMITER //
// create TRIGGER deleteEmployeeByDepartment
// AFTER DELETE on department 
// FOR EACH ROW
// BEGIN
//   delete from employee where department_id= old.id;
// END //
// DELIMITER ;


// DELIMITER //
// CREATE PROCEDURE createEmployee(_name varchar(50), _email varchar(50), _salary decimal(10,2), _department_id int)
// BEGIN
//  insert into employee(name, email, salary , department_id)
//  values (_name, _email, _salary, _deparment_id);
// END //
// DELIMITER ;
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Create Employee</h1>
    <form action="" method="post">
        <div>
            <label for="name">Name</label>
            <input type="text" name="name" id="">
        </div>

        <div>
            <label for="email">email</label>
            <input type="text" name="email" id="">
        </div>
        <div>
            <label for="salary">salary</label>
            <input type="text" name="salary" id="">
        </div>
        <div>
            <label for="department">department</label>
            <select name="department_id" id="">
                <?php
                $department = $db->query("select * from department");

                while ($row = $department->fetch_object()) {
                    echo "<option value='$row->id'>$row->name</option>";
                }
                ?>
            </select>
        </div>

        <div>
            <input type="submit" name="btn_employee_submit" value="sumbit">
        </div>
    </form>

    <h1>Create Department</h1>
    <form action="" method="post">
        <div>
            <label for="name">Name</label>
            <input type="text" name="name" id="">
        </div>

        <div>
            <label for="location">location</label>
            <input type="text" name="location" id="">
        </div>
        <div>
            <input type="submit" name="btn_department_submit" value="sumbit">
        </div>
    </form>
    <h1>Department</h1>
    <table border="1">
        <tr>

            <th>Id</th>
            <th>Name</th>
            <th>location</th>
            <th>Action</th>

        </tr>
        <?php
        $department = $db->query("select * from department");
        while ($row = $department->fetch_object()) {
            echo "
             
                  <tr>
                    <th>$row->id</th>
                    <th>$row->name</th>
                    <th>$row->location</th>
                    <th>
                       <a href='department.php?department_id=$row->id'>Delete</a>
                    </th>
                 </tr>
             
             ";
        }
        ?>
    </table>
    <h1>Employee</h1>
    <table border="1">
        <tr>

            <th>Name</th>
            <th>Email</th>
            <th>Salary</th>
            <th>Department</th>
        </tr>

        <?php
        $employee = $db->query("select * from employeeview");
        while ($row = $employee->fetch_object()) {
            echo "
             
                  <tr>
                    <th>$row->name</th>
                    <th>$row->email</th>
                    <th>$row->salary</th>
                    <th>$row->department</th>
                 </tr>
             
             ";
        }


        ?>
    </table>
</body>

</html>
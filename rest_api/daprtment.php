<?php
include_once "db_config.php";
$deparments = $db->query("select * from departments")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>All Department</h1>
    <form action="">
        <div>
            <label for="department">Department</label>
            <select name="department_id" id="department_id">
                <?php
                foreach ($deparments as $department) {
                    echo "<option value='{$department["id"]}'>{$department["name"]}</option>";
                }
                ?>
            </select>
            <div>
                <label for="student">Student</label>
                <select name="student_id" id="student_id">
                    <option disabled>Select a student</option>
                </select>
            </div>
    </form>


    <script>
        document.getElementById("department_id").addEventListener("change", function() {
                    let id = this.value;
                    let students=  document.getElementById("student_id");
                    fetch(`http://localhost/batch73/rest_api/all_student.php?id=${id}`, {
                            method: 'GET',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                        })
                        .then(res => {
                            //  console.log(res);
                             return res.json();
                        })
                        .then(data => {
                            console.log(data);
                            let html= "";
                            data.forEach((student)=>{
                               html+=`<option value="${student.name}">${student.name}</option>`
                            })
                            students.innerHTML= html;
                        })
                        .catch(error => console.log(error)
                    )


                    })
    </script>

</body>

</html>
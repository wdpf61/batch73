<?php
class StudentController
{
    function index()
    {
        $students = Student::all();
        view("students/index", compact("students"));
    }
    function save()
    {
        if (isset($_POST["btn_submit"])) {
            $name = $_POST["name"];
            $email = $_POST["email"];
            $phone = $_POST["phone"];
            $address = $_POST["address"];
            $student = new Student($name, $address, $phone, $email);
            $result =  $student->save();
            if ($result) {
                redirect("student");
            }
        }
    }
    function create()
    {
        view("students/create");
    }
    function edit($id)
    {
        $student = Student::find($id);
        view("students/edit", compact("student"));
    }
    function update()
    {
        if (isset($_POST["btn_submit"])) {
            $id = $_POST["id"];
            $name = $_POST["name"];
            $email = $_POST["email"];
            $phone = $_POST["phone"];
            $address = $_POST["address"];
            $student = new Student($name, $address, $phone, $email);
            $result =  $student->update($id);
            if ($result) {
               redirect("student/index");
            }
        }
    }


    function delete($id){
       Student::delete($id);
       redirect("student/index");
    }
}

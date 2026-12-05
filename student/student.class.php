<?php
class Student
{
  public $id;
  public $name;
  public $email;
  function __construct($_id, $_name, $_email)
  {
    $this->id = $_id;
    $this->name = $_name;
    $this->email = $_email;
  }

  function save()
  {
    $data = "$this->id,$this->name,$this->email\n";
    file_put_contents("student.txt",  $data, FILE_APPEND);
    return true;
  }


  static function show()
  {
    $data = file("student.txt", FILE_SKIP_EMPTY_LINES | FILE_IGNORE_NEW_LINES);
    return  $data;
  }


  function update()
  {
    $data = file("student.txt", FILE_SKIP_EMPTY_LINES | FILE_IGNORE_NEW_LINES);
    $students = "";
    foreach ($data as $row) {
      list($id) = explode(",", $row);
      if ($id == $this->id) {
        $students .= "$this->id,$this->name,$this->email\n";
      } else {
        $students .= "$row\n";
      }
    }
    file_put_contents("student.txt", $students);
    return true;
  }

  static function search($id)
  {
    $data = file("student.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($data as $row) {
      list($_id, $name, $email) = explode(",", $row);
      if ($id == $_id) {
        return [$_id, $name, $email];
      }
    }
  }

  static function delete($id)
  {
    $data = file("student.txt", FILE_SKIP_EMPTY_LINES | FILE_IGNORE_NEW_LINES);
    $students = "";
    foreach ($data as $row) {
      list($_id) = explode(",", $row);
      if ($id != $_id) {
        $students .= "$row\n";
      }
    }
    file_put_contents("student.txt", $students);
    return true;
  }


  function __toString()
  {
    echo "$this->id | $this->name | $this->email";
  }
}


//  $student= new Student(11, "Masud", "masud@gmail.com");
//  print_r($student->save());
// CRUD system 
// c create 
// r read 
// u update 
// d delete
// var_dump( Student::show());

// $stu= new Student(55,"Khaled", "khaled@gmail.com");
// echo $stu->update();

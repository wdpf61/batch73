<?php 
class Student{
  public $id;
  public $name;
  public $batch;
  public $result;
  public function __construct($id, $name, $batch, $result)
  {
    $this->id= $id;
    $this->name= $name;
    $this->batch= $batch;
    $this->result= $result;
  }
  static function find($id){
     $students= file("student.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
     foreach( $students as $student){
         list($_id, $name, $batch, $result)= explode(",", $student);
         if($id == $_id){
           return "Id: $_id Name: $name Batch: $batch , Result: $result";
         }
     }
     return "Not found ";
  }





  }











?>
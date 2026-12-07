<?php 
$db = new mysqli("localhost", "root", "", "akiz_school");

function response($data=[], $code=200){
  http_response_code($code);
  echo json_encode($data, JSON_INVALID_UTF8_SUBSTITUTE| JSON_UNESCAPED_UNICODE);
}
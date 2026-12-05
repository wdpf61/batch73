<?php 
$db=new mysqli("localhost", "root", "","school");



function response(array $data , $status=200){
   http_response_code($status);
   echo json_encode($data, JSON_PRETTY_PRINT| JSON_UNESCAPED_UNICODE);
}

 //  https://stackoverflow.com/questions/13170819/what-is-htaccess-file 

?>

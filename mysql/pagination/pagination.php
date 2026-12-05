<?php 
 $db= new mysqli("localhost", "root", "", "akiz_school");
 $limit=3;
 $page= max(1, ($_GET["page"] ?? 1));
 $total_record= $db->query("select count(*) from students")->fetch_column();
 $total_page= ceil( $total_record / $limit) ;
 $offset= ($page - 1) * $limit; 
 $students= $db->query("select * from students limit $limit offset $offset")->fetch_all(MYSQLI_ASSOC);
//  print_r($students);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
    <table class="table table-striped">
         <thead>
               <tr>
                  <th>Id</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>City</th>
               </tr>
         </thead>
         <tbody>
              <?php foreach($students as $student):?>
                 <tr>
                     <td> <?= $student["id"]?> </td>
                     <td> <?= $student["name"]?> </td>
                     <td> <?= $student["email"]?> </td>
                     <td> <?= $student["city"]?> </td>
                 </tr>
              <?php endforeach ?>
         </tbody>
    </table>

      <nav>
         <ul class="pagination">
             <?php 
                for($i=1; $i<= $total_page; $i++){
                    $active= $page == $i ? "active" :"";
                  echo "
                   <li class='page-item  $active'>
                      <a class='page-link' href='pagination.php?page=$i'>$i</a>
                   </li>
                  ";

                }
             
             ?>
             
         </ul>
      </nav>

</body>
</html>
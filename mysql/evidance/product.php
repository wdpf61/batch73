<?php
$db = new  mysqli("localhost", "root", "", 
"test");

if(isset($_POST["btn_submit"])){
    $name= $_POST["name"];
    $address= $_POST["address"];
    $contact= $_POST["contact"];
    $db->query("call createManufacturer
    ('$name', ' $address', '$contact')");
    echo "saved successfully";
}

if(isset($_GET["id"])){
   $id= $_GET["id"];
   $db->query("delete from manufacturer 
   where id=$id");
   echo "deleted successfully";

}
// // create view 
// create view productView as select p.id , p.name , p.price , m.name manufacturer form product
//   join manufacturer m on m.id = p.manufacturer_id where p.price > 3000;

// store procedure 
// DELIMITER //
// CREATE PROCEDURE createManufacturer(_name varchar(50), _address varchar(100), _contact_no varchar(50))
// BEGIN
//  INSERT INTO manufacturer(name, address, contact_no)VALUES (_name, _address, _contact_no);
// END;
// DELIMITER ;

// // create trigger 
// DELIMITER //
// CREATE TRIGGER deleteProductByManufacturer
// AFTER DELETE ON manufacturer
// FOR EACH ROW
// BEGIN
//  DELETE from product WHERE manufacturer_id= old.id; 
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

      <form action="" method="post">
          <div>
              <label for="name">Name</label>
              <input type="text" name="name">
          </div>
          <div>
              <label for="address">address</label>
              <input type="text" name="address">
          </div>
          <div>
              <label for="contact">contact</label>
              <input type="text" name="contact">
          </div>
          <div>
              <input type="submit" name="btn_submit">
          </div>
      </form>







    <h1>Product</h1>
    <table>
        <tr>
            <th>Id</th>
            <th>name</th>
            <th>price</th>
            <th>manufacturer</th>
        </tr>

        <?php
        $products = $db->query("select * from productView");
        while ($row = $products->fetch_object()){
            echo "
               <tr>
                    <th>$row->id</th>
                    <th>$row->name</th>
                    <th>$row->price</th>
                    <th>$row->manufacturer</th>
               </tr>
             ";
        }
        ?>
    </table>
    <h1>Manufacturer</h1>
    <table>
        <tr>
            <th>Id</th>
            <th>name</th>
            <th>address</th>
            <th>contact no</th>
            <th>Action</th>
        </tr>

        <?php
       $manufacturer = $db->query("select * from manufacturer");
        while ($row = $manufacturer->fetch_object()) {
            echo "
               <tr>
                    <th>$row->id</th>
                    <th>$row->name</th>
                    <th>$row->address</th>
                    <th>$row->contact_no</th>
                    <th>
                       <a href='product.php?
                       id=$row->id'>
                       Delete</a>
                    </th>
               </tr>
             ";
        }



        ?>
    </table>


</body>

</html>
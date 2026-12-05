<?php
try {
    $db = new PDO("sqlite:ecom.db");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (Throwable $th) {
    echo $th->getMessage();
}

// $result =  $db->query("
//    create table products(
//     id integer primary key autoincrement,
//     name varchar(50),
//     price real,
//     brand varchar(50)
//     );
// ");
// $result =  $db->query("
//     INSERT INTO products (name, price, brand) VALUES
//   ('Wireless Mechanical Keyboard', 89.99, 'KeyChron'),
//   ('Ergonomic Wireless Mouse', 49.99, 'Logitech'),
//   ('27-inch 4K IPS Monitor', 349.00, 'Dell'),
//   ('USB-C Hub Multiport Adapter', 34.50, 'Anker'),
//   ('Noise-Canceling Over-Ear Headphones', 229.99, 'Sony'),
//   ('Portable NVMe SSD 1TB', 94.99, 'Samsung'),
//   ('Smart Fitness Watch', 179.00, 'Garmin'),
//   ('Stainless Steel Insulated Tumbler', 24.95, 'Hydro Flask'),
//   ('Compact Espresso Machine', 199.99, 'Breville'),
//   ('Robot Vacuum Cleaner', 279.00, 'Roborock'),
//   ('Air Purifier HEPA 13', 139.99, 'Levoit'),
//   ('Standing Desk Frame', 299.00, 'FlexiSpot'),
//   ('LED Desk Lamp with Dimmer', 39.99, 'BenQ'),
//   ('Waterproof Travel Backpack 30L', 119.00, 'Peak Design'),
//   ('Electric Gooseneck Kettle', 74.99, 'Fellow'),
//   ('Mirrorless Digital Camera Body', 899.00, 'Canon'),
//   ('Action Camera 4K Waterproof', 249.99, 'GoPro'),
//   ('Portable Bluetooth Speaker', 69.99, 'JBL'),
//   ('Smart Wi-Fi Plug 2-Pack', 22.99, 'TP-Link'),
//   ('Memory Foam Seat Cushion', 44.99, 'Purple');

// ");


$products = $db->query("select * from products")->fetchAll();
$products = array_map(fn($d) => (object)$d, $products);
// print_r($products);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table>
        <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Price</th>
            <th>Brand</th>
        </tr>
        <?php foreach ($products as $product) : ?>
            <tr>
                <th><?= $product->id ?> </th>
                <th><?= $product->name ?> </th>
                <th><?= $product->price ?> </th>
                <th><?= $product->brand ?> </th>
               
            </tr>
        <?php endforeach ?>

    </table>
</body>

</html>
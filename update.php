<?php
$prodID = $_POST['id'];
$prodName = $_POST['name'];
$prodDesc = $_POST['desc'];
$prodPrice = $_POST['price'];

// echo "Product Name: $prodname <br>";
// echo "Product Description: $proddesc <br>";
// echo "Product Price: $prodprice <br>";
include 'connect.php';

$sql = "UPDATE products 
        SET name = '$prodName', 
            description = '$prodDesc',  
            price = $prodPrice
        WHERE id = $prodID";


if ($conn->query($sql) === TRUE) {
    // echo "New record created successfully";
    //redirect to file read_one (view data)
    header('Location: read_all.php');
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
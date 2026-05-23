<?php
include '../config/db.php';

if(isset($_POST['add'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "../uploads/".$image);

    $stmt = $conn->prepare("INSERT INTO products(name,price,image,description) VALUES(?,?,?,?)");
    $stmt->bind_param("sdss", $name, $price, $image, $description);

    if($stmt->execute()) {
        echo "Product Added";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="form-box">
<h2>Add Product</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="name" placeholder="Product Name" required>
<input type="number" name="price" placeholder="Price" required>
<textarea name="description" placeholder="Description"></textarea>
<input type="file" name="image" required>

<button type="submit" name="add">Add Product</button>

</form>
</div>

</body>
</html>
<?php
include 'config/db.php';

$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Our Dresses</h1>

<div class="products">

<?php while($row = $result->fetch_assoc()) { ?>

<div class="card">
    <img src="uploads/<?php echo $row['image']; ?>">
    <h3><?php echo $row['name']; ?></h3>
    <p>$<?php echo $row['price']; ?></p>
    <p><?php echo $row['description']; ?></p>
</div>

<?php } ?>

</div>

</body>
</html>
<?php
include '../config/db.php';

if($_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<h1>Admin Dashboard</h1>

<a href="add_product.php">Add Product</a>
<a href="../auth/logout.php">Logout</a>

</body>
</html>
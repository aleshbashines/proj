<?php
include '../config/db.php';
include '../config/security.php';

if(isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = encryptData($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $conn->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)");
    $stmt->bind_param("sss", $name, $email, $password);

    if($stmt->execute()) {
        echo "Registration Successful";
    } else {
        echo "Error";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="form-box">
<h2>Register</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>

    <button type="submit" name="register">Register</button>
</form>

<a href="login.php">Login</a>
</div>

</body>
</html>
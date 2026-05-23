<?php
include '../config/db.php';
include '../config/security.php';

if(isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = $conn->query("SELECT * FROM users");

    while($row = $query->fetch_assoc()) {

        $decryptedEmail = decryptData($row['email']);

        if($decryptedEmail == $email && password_verify($password, $row['password'])) {

            $_SESSION['user'] = $row['name'];
            $_SESSION['role'] = $row['role'];

            if($row['role'] == 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../index.php");
            }
        }
    }

    echo "Invalid Login";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="form-box">
<h2>Login</h2>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>

    <button type="submit" name="login">Login</button>
</form>

<a href="register.php">Register</a>
</div>

</body>
</html>
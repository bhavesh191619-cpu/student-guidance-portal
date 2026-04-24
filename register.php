<?php
include "db.php";

if (isset($_POST['register'])) {

    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if ($password !== $confirm) {
        echo "<script>alert('Passwords do not match');</script>";
        exit;
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO users (full_name, email, password)
              VALUES ('$name', '$email', '$hashed')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Registration successful');</script>";
    } else {
        echo "<script>alert('Email already exists');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | Career Guidance</title>

    <!-- CSS -->
    <link rel="stylesheet" href="register.css">
</head>
<body>

<div class="register-wrapper">

    <!-- Left panel -->
    <div class="left-panel">
        <div id="face" class="face">😊</div>
        <h2>Join Us</h2>
        <p>Create your account and start your career journey</p>
    </div>

    <!-- Right panel -->
    <div class="right-panel">
        <h1>Create Account</h1>

        <form method="POST" action="register.php">

            <div class="input-group">
                <label>Full Name</label>
                <input type="text" name="full_name" required>
            </div>

            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="input-group">
                <label>Confirm Password</label>
                <input type="password" id="confirm" name="confirm" required>
            </div>

            <button type="submit" name="register">Register</button>

            <p class="login-text">
                Already have an account?
                <a href="login.php">Login here</a>
            </p>
        </form>
    </div>

</div>

<!-- JavaScript -->
<script src="register.js"></script>

</body>
</html>

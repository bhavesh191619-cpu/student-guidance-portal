<?php
include "db.php";
session_start();

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];
    $ip = $_SERVER['REMOTE_ADDR'];

    // Check user by email
    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        // Verify password
        if (password_verify($password, $user['password'])) {

            // Create session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];

            // Log SUCCESS login
            mysqli_query(
                $conn,
                "INSERT INTO login_logs (user_id, email, ip_address, status)
                 VALUES ({$user['id']}, '$email', '$ip', 'success')"
            );

            header("Location: index.php");
            exit;

        } else {

            // Log FAILED login (wrong password)
            mysqli_query(
                $conn,
                "INSERT INTO login_logs (user_id, email, ip_address, status)
                 VALUES (NULL, '$email', '$ip', 'failed')"
            );

            echo "<script>alert('Wrong password');</script>";
        }

    } else {

        // Log FAILED login (user not found)
        mysqli_query(
            $conn,
            "INSERT INTO login_logs (user_id, email, ip_address, status)
             VALUES (NULL, '$email', '$ip', 'failed')"
        );

        echo "<script>alert('User not found');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Career Guidance</title>

    <!-- CSS -->
    <link rel="stylesheet" href="login.css">
</head>
<body>

<div class="login-wrapper">

    <!-- Left panel -->
    <div class="left-panel">
        <div id="face" class="face">🙂</div>
        <h2>Welcome Back</h2>
        <p>Login to continue your career journey</p>
    </div>

    <!-- Right panel -->
    <div class="right-panel">
        <h1>Login</h1>

        <form method="POST">

            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>

            <button type="submit" name="login">Login</button>

            <p class="register-text">
                New user? <a href="register.php">Register here</a>
            </p>

        </form>
    </div>

</div>

<!-- JavaScript -->
<script src="login.js"></script>

</body>
</html>

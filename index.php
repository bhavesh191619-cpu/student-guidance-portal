<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Career Guidance | Home</title>

<style>
body{
    margin:0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg,#f9d423,#ff4e50);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}
.card{
    background:#fff;
    width:380px;
    padding:30px;
    border-radius:16px;
    box-shadow:0 20px 40px rgba(0,0,0,.2);
    text-align:center;
    animation:fadeIn 0.8s ease;
}
h2{
    margin-bottom:20px;
}
input,select{
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:16px;
}
button{
    width:100%;
    padding:12px;
    background:#6c7cf0;
    border:none;
    border-radius:10px;
    color:#fff;
    font-size:17px;
    cursor:pointer;
}
button:hover{
    background:#5a6be0;
}
.form input,
.form select {
    width: 100%;
    height: 50px;              /* 🔑 same height */
    padding: 0 14px;
    font-size: 16px;
    border: 1px solid #ddd;
    border-radius: 10px;
    outline: none;
    box-sizing: border-box;
}

.form input:focus,
.form select:focus {
    border-color: #6c7cf0;
}
@keyframes fadeIn{
    from{opacity:0;transform:scale(.9);}
    to{opacity:1;transform:scale(1);}
}
</style>
</head>

<body>

<div class="card">
    <h2>Career Eligibility Check</h2>

    <form method="POST" action="eligibility.php" class="form">

    <input 
        type="number" 
        name="percentage" 
        placeholder="Enter 12th Percentage" 
        required
    >

    <select name="stream" required>
        <option value="">Select Stream</option>
        <option value="science">Science</option>
        <option value="commerce">Commerce</option>
        <option value="arts">Arts</option>
    </select>

    <button type="submit" name="check">
        Check Eligibility
    </button>

</form>
</div>

</body>
</html>
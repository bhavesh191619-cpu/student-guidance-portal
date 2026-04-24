<?php
session_start();

if (!isset($_POST['percentage'], $_POST['stream'])) {
    echo "Invalid access";
    exit;
}

$percentage = (int)$_POST['percentage'];
$stream = $_POST['stream'];

$eligible = false;

if ($stream === "science" && $percentage >= 70) {
    $eligible = true;
}
elseif ($stream === "commerce" && $percentage >= 65) {
    $eligible = true;
}
elseif ($stream === "arts" && $percentage >= 60) {
    $eligible = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Eligibility Result</title>

<style>
body{
    margin:0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg,#667eea,#764ba2);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}
.result-box{
    background:#fff;
    padding:40px;
    width:360px;
    border-radius:16px;
    text-align:center;
    box-shadow:0 20px 40px rgba(0,0,0,.25);
    animation:pop 0.7s ease;
}
h2{
    margin-bottom:15px;
}
.success{color:#2ecc71;}
.fail{color:#e74c3c;}
a{
    display:inline-block;
    margin-top:20px;
    padding:12px 25px;
    background:#6c7cf0;
    color:#fff;
    border-radius:10px;
    text-decoration:none;
}
@keyframes pop{
    from{transform:scale(.85);opacity:0;}
    to{transform:scale(1);opacity:1;}
}
</style>
</head>

<body>

<div class="result-box">
<?php if($eligible): ?>
    <h2 class="success">🎉 You are Eligible!</h2>
    <p>Based on your marks and stream.</p>
    <a href="guidance.php">View Full Guidance</a>
<?php else: ?>
    <h2 class="fail">❌ Not Eligible</h2>
    <p>Try alternative courses or study abroad.</p>
    <a href="index.php">Go Back</a>
<?php endif; ?>
</div>

</body>
</html>

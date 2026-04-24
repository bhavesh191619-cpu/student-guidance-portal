<?php
$class = $_POST['class'];
$percentage = $_POST['percentage'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>College Suggestions</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="card">
    <h1><i class="fa-solid fa-graduation-cap"></i> College Suggestions</h1>

    <?php
    if ($class == "12" && $percentage >= 70) {
        echo "
        <ul>
            <li>Government Engineering Colleges</li>
            <li>State Level Engineering Colleges</li>
            <li>Top Private Engineering Colleges</li>
        </ul>";
    }

    if ($class == "12" && $percentage < 70) {
        echo "
        <ul>
            <li>Private Engineering Colleges</li>
            <li>Diploma to Degree Programs</li>
            <li>Skill-Based Degree Colleges</li>
        </ul>";
    }
    ?>

    <p class='footer-text'>College list is indicative, not final.</p>
</div>

</body>
</html>

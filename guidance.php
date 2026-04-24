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
<title>Career Guidance</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Segoe UI', sans-serif;
}

body{
    background: linear-gradient(120deg,#ffcc70,#ff8c42);
    min-height:100vh;
}

/* HEADER */
header{
    background:#fff;
    padding:20px 60px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

header h1{
    font-size:24px;
    color:#333;
}

header a{
    text-decoration:none;
    background:#6c7cf0;
    color:#fff;
    padding:10px 20px;
    border-radius:8px;
}

/* PAGE SECTION */
.section{
    padding:70px 10%;
}

.section h2{
    font-size:34px;
    margin-bottom:20px;
    color:#222;
}

.section p{
    font-size:18px;
    color:#444;
    max-width:900px;
}

/* CARD GRID */
.grid{
    margin-top:40px;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:30px;
}

.card{
    background:#fff;
    padding:25px;
    border-radius:16px;
    box-shadow:0 15px 40px rgba(0,0,0,0.12);
    transition:transform 0.3s;
}

.card:hover{
    transform:translateY(-10px);
}

.card h3{
    font-size:22px;
    margin-bottom:10px;
}

.card p{
    font-size:15px;
    color:#555;
    margin-bottom:10px;
}

.card a{
    display:inline-block;
    margin-top:10px;
    color:#6c7cf0;
    font-weight:600;
    text-decoration:none;
}

/* FOOTER */
footer{
    background:#111;
    color:#fff;
    text-align:center;
    padding:25px;
    margin-top:80px;
}
</style>
</head>

<body>

<header>
    <h1>Career Guidance Portal</h1>
    <a href="logout.php">Logout</a>
</header>

<!-- INDIA SECTION -->
<section class="section">
    <h2>📘 Study in India (After 12th)</h2>
    <p>
        Based on your eligibility, these are the best career options available in India.
    </p>

    <div class="grid">
        <div class="card">
            <h3>B.Tech / Engineering</h3>
            <p>Streams: CSE, IT, AI, Mechanical, Civil</p>
            <p>Average Fees: ₹80,000 – ₹2,50,000 / year</p>
        </div>

        <div class="card">
            <h3>BCA / BSc IT</h3>
            <p>Best for software & IT careers</p>
            <p>Average Fees: ₹50,000 – ₹1,50,000 / year</p>
        </div>

        <div class="card">
            <h3>B.Com / BBA</h3>
            <p>Finance, Management & Business</p>
            <p>Average Fees: ₹40,000 – ₹1,20,000 / year</p>
        </div>

        <div class="card">
            <h3>Government Exams</h3>
            <p>SSC, Banking, Defence, Railway</p>
            <p>Low cost – high competition</p>
        </div>
    </div>
</section>

<!-- ABROAD SECTION -->
<section class="section">
    <h2>🌍 Study Abroad Opportunities</h2>
    <p>
        Explore international education options with estimated costs and official resources.
    </p>

    <div class="grid">

        <div class="card">
            <h3>🇬🇧 United Kingdom</h3>
            <p>Courses: IT, Business, Engineering</p>
            <p>Fees: £10,000 – £25,000 / year</p>
            <p>Total Cost: ₹15–30 Lakhs</p>
            <a href="https://www.gov.uk/student-visa" target="_blank">Official UK Student Visa</a>
        </div>

        <div class="card">
            <h3>🇺🇸 United States</h3>
            <p>Courses: STEM, Management</p>
            <p>Fees: $20,000 – $40,000 / year</p>
            <p>Total Cost: ₹25–45 Lakhs</p>
            <a href="https://educationusa.state.gov" target="_blank">Education USA</a>
        </div>

        <div class="card">
            <h3>🇨🇦 Canada</h3>
            <p>Courses: Diploma, Degree, PG</p>
            <p>Fees: CAD 15,000 – 30,000 / year</p>
            <p>Total Cost: ₹18–35 Lakhs</p>
            <a href="https://www.canada.ca/en/immigration-refugees-citizenship/services/study-canada.html" target="_blank">Canada Study Portal</a>
        </div>

        <div class="card">
            <h3>🇩🇪 Germany</h3>
            <p>Courses: Engineering, Research</p>
            <p>Fees: Mostly FREE</p>
            <p>Total Cost: ₹10–15 Lakhs</p>
            <a href="https://www.daad.de/en/" target="_blank">DAAD Germany</a>
        </div>

        <div class="card">
            <h3>🇦🇺 Australia</h3>
            <p>Courses: IT, Business, Health</p>
            <p>Fees: AUD 20,000 – 35,000 / year</p>
            <p>Total Cost: ₹22–40 Lakhs</p>
            <a href="https://studyinaustralia.gov.au" target="_blank">Study in Australia</a>
        </div>

    </div>
</section>

<footer>
    © <?php echo date("Y"); ?> Career Guidance Portal | Designed for Students
</footer>

</body>
</html>

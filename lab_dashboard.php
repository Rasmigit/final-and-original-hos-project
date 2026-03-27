<?php
session_start();
if(!isset($_SESSION['lab_user'])){
    header("Location: lab_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Lab Dashboard | Care Weave</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:linear-gradient(135deg,#0f172a,#1e293b);
    color:#0f172a;
}

/* HEADER */
.header{
    background:linear-gradient(90deg,#1e3a8a,#2563eb);
    padding:22px 50px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 10px 30px rgba(0,0,0,0.25);
}

.header h2{
    font-size:24px;
    color:white;
}

.logout{
    background:#ef4444;
    padding:10px 20px;
    border-radius:8px;
    text-decoration:none;
    color:white;
    font-weight:600;
    transition:0.3s;
}

.logout:hover{
    background:#dc2626;
}

/* CONTAINER */
.container{
    max-width:1200px;
    margin:60px auto;
    padding:0 20px;
}

/* WELCOME */
.welcome{
    background:white;
    padding:40px;
    border-radius:20px;
    margin-bottom:45px;
    box-shadow:0 20px 50px rgba(0,0,0,0.15);
}

.welcome h3{
    font-size:26px;
    color:#1e3a8a;
}

.welcome p{
    margin-top:8px;
    color:#475569;
    font-size:15px;
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:35px;
}

/* CARD */
.card{
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 15px 40px rgba(0,0,0,0.15);
    transition:0.35s;
    border-top:4px solid #2563eb;
}

.card:hover{
    transform:translateY(-8px);
    box-shadow:0 25px 60px rgba(37,99,235,0.25);
}

.card h4{
    font-size:20px;
    color:#1e3a8a;
    margin-bottom:12px;
}

.card p{
    font-size:14px;
    color:#475569;
    margin-bottom:20px;
}

.card a{
    display:inline-block;
    background:#2563eb;
    color:white;
    padding:10px 20px;
    border-radius:10px;
    text-decoration:none;
    font-weight:500;
    transition:0.3s;
}

.card a:hover{
    background:#1e40af;
}

/* BADGES */
.badge{
    display:inline-block;
    padding:6px 14px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
    margin-bottom:14px;
}

.pending{
    background:#fef3c7;
    color:#92400e;
}

.completed{
    background:#dcfce7;
    color:#166534;
}

/* FOOTER */
footer{
    margin-top:80px;
    text-align:center;
    color:#94a3b8;
    padding-bottom:30px;
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <h2>🧪 Care Weave – Laboratory Dashboard</h2>
    <a href="logout.php" class="logout">Logout</a>
</div>

<!-- CONTENT -->
<div class="container">

    <!-- WELCOME -->
    <div class="welcome">
        <h3>Welcome, Lab Technician</h3>
        <p>Manage lab test requests, upload reports, and verify diagnostics efficiently.</p>
    </div>

    <!-- DASHBOARD CARDS -->
    <div class="grid">

        <!-- PENDING TESTS -->
        <div class="card">
            <span class="badge pending">Pending</span>
            <h4>⏳ Pending Lab Tests</h4>
            <p>View lab test requests sent by doctors that require diagnostics.</p>
            <a href="pending_lab_tests.php">View Pending Tests</a>
        </div>

        <!-- UPLOAD REPORT -->
        <div class="card">
            <h4>📤 Upload Lab Report</h4>
            <p>Upload verified lab reports and attach them to test requests.</p>
            <a href="upload_report.php">Upload Report</a>
        </div>

        <!-- VIEW REPORTS -->
        <div class="card">
            <span class="badge completed">Completed</span>
            <h4>📄 View Lab Reports</h4>
            <p>View and download completed lab reports shared with doctors.</p>
            <a href="view_lab_reports.php">View Reports</a>
        </div>

    </div>

</div>

<footer>
© 2025 Care Weave — Context-Aware Healthcare Platform
</footer>

</body>
</html>

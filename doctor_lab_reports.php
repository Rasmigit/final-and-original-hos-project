<?php
session_start();
include "db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    header("Location: index.html");
    exit();
}

$result = mysqli_query(
    $conn,
    "SELECT patient_name, report_file, uploaded_at 
     FROM lab_reports 
     ORDER BY uploaded_at DESC"
);
?>
<!DOCTYPE html>
<html>
<head>
<title>Lab Reports | Care Weave</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
*{
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    margin:0;
    background:linear-gradient(135deg,#0f172a,#1e293b,#0f172a);
    color:#f1f5f9;
}

/* SAME WRAPPER WIDTH AS DASHBOARD */
.wrapper{
    max-width:1250px;
    margin:0 auto;
    padding:40px 30px;
}

/* HEADER */
.header{
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(18px);
    padding:22px 30px;
    border-radius:22px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 20px 50px rgba(0,0,0,.5);
    margin-bottom:40px;
}

.header h2{
    margin:0;
    font-weight:700;
    color:white;
}

.header a{
    text-decoration:none;
    background:#2563eb;
    color:white;
    padding:8px 16px;
    border-radius:10px;
    font-weight:600;
    transition:.3s;
}

.header a:hover{
    transform:scale(1.05);
}

/* CARD */
.card{
    background:#ffffff;
    color:#1e293b;
    padding:35px;
    border-radius:28px;
    box-shadow:0 30px 70px rgba(0,0,0,.6);
    animation:fadeUp .6s ease;
}

@keyframes fadeUp{
    from{opacity:0;transform:translateY(20px);}
    to{opacity:1;transform:translateY(0);}
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    border-radius:15px;
    overflow:hidden;
}

th{
    background:linear-gradient(90deg,#2563eb,#3b82f6);
    color:white;
    padding:14px;
    font-size:13px;
    letter-spacing:.5px;
}

td{
    padding:14px;
    text-align:center;
    border-bottom:1px solid #e5e7eb;
}

tr:hover{
    background:#f1f5ff;
    transition:.2s;
}

.empty{
    padding:30px;
    text-align:center;
    color:#64748b;
}

/* VIEW BUTTON */
.view{
    background:#2563eb;
    color:white;
    padding:6px 14px;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;
    transition:.3s;
}

.view:hover{
    background:#1d4ed8;
    transform:scale(1.05);
}
</style>
</head>

<body>

<div class="wrapper">

<div class="header">
    <h2>📄 Lab Reports</h2>
    <a href="doctor_dashboard.php">⬅ Back to Dashboard</a>
</div>

<div class="card">
<table>
<tr>
    <th>Patient</th>
    <th>Report</th>
    <th>Date</th>
</tr>

<?php
if (mysqli_num_rows($result) === 0) {
    echo "<tr><td colspan='3' class='empty'>No lab reports available</td></tr>";
} else {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
            <td>{$row['patient_name']}</td>
            <td>
                <a class='view' href='{$row['report_file']}' target='_blank'>View</a>
            </td>
            <td>{$row['uploaded_at']}</td>
        </tr>";
    }
}
?>
</table>
</div>

</div>

</body>
</html>
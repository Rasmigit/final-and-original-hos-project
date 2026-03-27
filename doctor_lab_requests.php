<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "doctor") {
    header("Location: index.html");
    exit();
}
include "db.php";
?>
<!DOCTYPE html>
<html>
<head>
<title>Lab Test Requests | Care Weave</title>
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

/* SAME WIDTH AS DASHBOARD */
.wrapper{
    max-width:1250px;
    margin:0 auto;
    padding:40px 30px;
}

/* HEADER */
.nav-bar{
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

.nav-bar h2{
    margin:0;
    font-weight:700;
    color:white;
}

.nav-bar a{
    text-decoration:none;
    background:#2563eb;
    color:white;
    padding:8px 16px;
    border-radius:10px;
    font-weight:600;
    transition:.3s;
}

.nav-bar a:hover{
    transform:scale(1.05);
}

/* CARD */
.card{
    background:#ffffff;
    color:#1e293b;
    padding:35px;
    border-radius:28px;
    box-shadow:0 30px 70px rgba(0,0,0,.6);
    margin-bottom:35px;
    animation:fadeUp .6s ease;
}

@keyframes fadeUp{
    from{opacity:0;transform:translateY(20px);}
    to{opacity:1;transform:translateY(0);}
}

.card h3{
    margin-top:0;
    margin-bottom:25px;
    color:#1e293b;
}

/* FORM */
.form-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
}

.form-grid input,
.form-grid select{
    padding:12px;
    border-radius:10px;
    border:1px solid #d1d5db;
    font-size:14px;
}

.form-grid input:focus,
.form-grid select:focus{
    outline:none;
    border-color:#2563eb;
    box-shadow:0 0 0 3px rgba(37,99,235,0.15);
}

.form-grid button{
    background:#2563eb;
    color:#fff;
    border:none;
    padding:12px;
    border-radius:12px;
    cursor:pointer;
    font-size:15px;
    font-weight:600;
    transition:.3s;
}

.form-grid button:hover{
    background:#1d4ed8;
    transform:scale(1.05);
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
}

/* STATUS BADGES */
.badge{
    padding:6px 14px;
    border-radius:999px;
    font-size:13px;
    font-weight:600;
}

.pending{
    background:#fef3c7;
    color:#92400e;
}

.completed{
    background:#dcfce7;
    color:#166534;
}

/* EMPTY STATE */
.empty{
    text-align:center;
    padding:30px;
    color:#64748b;
}
</style>
</head>

<body>

<div class="wrapper">

<div class="nav-bar">
    <h2>🧪 Lab Test Requests</h2>
    <a href="doctor_dashboard.php">⬅ Back to Dashboard</a>
</div>

<!-- SEND REQUEST -->
<div class="card">
<h3>📤 Send New Lab Request</h3>

<form method="post" action="save_lab_request.php">
<div class="form-grid">
    <input type="number" name="appointment_id" placeholder="Appointment ID" required>
    <input type="text" name="patient_name" placeholder="Patient Name" required>

    <select name="test_type" required>
        <option value="">Select Test</option>
        <option value="Blood Test">Blood Test</option>
        <option value="Urine Test">Urine Test</option>
        <option value="X-Ray">X-Ray</option>
        <option value="ECG">ECG</option>
    </select>

    <button type="submit">Send to Lab</button>
</div>
</form>
</div>

<!-- SENT REQUESTS -->
<div class="card">
<h3>📋 Sent Requests</h3>

<table>
<tr>
    <th>ID</th>
    <th>Patient</th>
    <th>Test</th>
    <th>Status</th>
    <th>Date</th>
</tr>

<?php
$q = mysqli_query($conn, "SELECT * FROM lab_tests ORDER BY created_at DESC");

if (!$q) {
    echo "<tr><td colspan='5' class='empty'>Lab test table not available</td></tr>";
} elseif (mysqli_num_rows($q) === 0) {
    echo "<tr><td colspan='5' class='empty'>No lab requests sent</td></tr>";
} else {
    while ($row = mysqli_fetch_assoc($q)) {
        $statusClass = ($row['status'] === 'Completed') ? 'completed' : 'pending';

        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['patient_name']}</td>
            <td>{$row['test_type']}</td>
            <td><span class='badge $statusClass'>{$row['status']}</span></td>
            <td>{$row['created_at']}</td>
        </tr>";
    }
}
?>
</table>
</div>

</div>

</body>
</html>
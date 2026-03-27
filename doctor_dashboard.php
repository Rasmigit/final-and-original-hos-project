<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== "doctor"){
    header("Location: index.html");
    exit();
}
include "db.php";

/* ===== LIVE QUEUE CALCULATION ===== */
$waiting = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) AS c FROM appointments WHERE status='Waiting'")
)['c'];

$completed = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) AS c FROM appointments WHERE status='Completed'")
)['c'];

$current = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT token_number FROM appointments 
                        WHERE status='Waiting' 
                        ORDER BY token_number ASC 
                        LIMIT 1")
);
$currentToken = $current['token_number'] ?? 0;
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Doctor Dashboard | Care Weave</title>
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

/* CENTERED WRAPPER (FIXES BLANK SPACE + SIZE ISSUE) */
.wrapper{
    max-width:1250px;   /* slightly wider */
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

.nav-links a{
    color:#cbd5e1;
    text-decoration:none;
    margin-left:20px;
    font-weight:600;
    transition:.3s;
}

.nav-links a:hover{
    color:white;
}

.logout{
    background:#ef4444;
    padding:8px 16px;
    border-radius:10px;
    color:white !important;
}

/* STAT CARDS */
.queue-bar{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(230px,1fr));
    gap:25px;
    margin-bottom:40px;
}

.queue-box{
    background:#ffffff;
    color:#1e293b;
    padding:35px;
    border-radius:22px;
    text-align:center;
    box-shadow:0 25px 60px rgba(0,0,0,.5);
    transition:.3s;
}

.queue-box:hover{
    transform:translateY(-6px);
}

.queue-box h2{
    font-size:42px;
    margin:0;
    font-weight:700;
    color:#2563eb;
}

/* APPOINTMENTS CARD */
.card{
    background:#ffffff;
    color:#1e293b;
    padding:35px;
    border-radius:28px;
    box-shadow:0 30px 70px rgba(0,0,0,.6);
}

.card h3{
    margin-top:0;
    margin-bottom:25px;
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

.status-waiting{
    color:#f59e0b;
    font-weight:600;
}

.status-completed{
    color:#16a34a;
    font-weight:600;
}

.btn{
    background:#2563eb;
    color:white;
    padding:6px 14px;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;
    transition:.3s;
}

.btn:hover{
    transform:scale(1.05);
}
</style>
</head>

<body>

<div class="wrapper">

<div class="nav-bar">
    <h2>👨‍⚕️ Doctor Dashboard</h2>
    <div class="nav-links">
        <a href="doctor_dashboard.php">Overview</a>
        <a href="doctor_lab_requests.php">Lab Tests</a>
        <a href="doctor_lab_reports.php">Lab Reports</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</div>

<div class="queue-bar">
    <div class="queue-box">
        <h2 class="counter" data-target="<?= $currentToken ?>">0</h2>
        <p>Now Consulting</p>
    </div>
    <div class="queue-box">
        <h2 class="counter" data-target="<?= $waiting ?>">0</h2>
        <p>Patients Waiting</p>
    </div>
    <div class="queue-box">
        <h2 class="counter" data-target="<?= $completed ?>">0</h2>
        <p>Completed</p>
    </div>
</div>

<div class="card">
<h3>📅 Appointments & Token Queue</h3>

<table>
<tr>
<th>ID</th>
<th>Patient</th>
<th>Phone</th>
<th>Date</th>
<th>Token</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM appointments ORDER BY token_number ASC");
while($row = mysqli_fetch_assoc($result)){
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['phone']}</td>
        <td>{$row['date']}</td>
        <td>{$row['token_number']}</td>
        <td class='".($row['status']=='Waiting'?'status-waiting':'status-completed')."'>{$row['status']}</td>
        <td>";

    if($row['status'] === 'Waiting'){
        echo "<a class='btn' href='next_patient.php?id={$row['id']}'>Next</a>";
    } else {
        echo "-";
    }

    echo "</td></tr>";
}
?>
</table>
</div>

</div>

<script>
/* COUNTER ANIMATION */
const counters=document.querySelectorAll('.counter');
counters.forEach(counter=>{
    const update=()=>{
        const target=+counter.getAttribute('data-target');
        const count=+counter.innerText;
        const increment=target/20;
        if(count<target){
            counter.innerText=Math.ceil(count+increment);
            setTimeout(update,25);
        }else{
            counter.innerText=target;
        }
    }
    update();
});
</script>

</body>
</html>
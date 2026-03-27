<?php
session_start();
if (!isset($_SESSION['lab_user'])) {
    header("Location: lab_login.php");
    exit();
}
include "db.php";

/* FETCH PENDING LAB REQUESTS */
$sql = "SELECT * FROM lab_tests WHERE status='Pending' ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);

if($result === false){
    die("SQL Error: " . mysqli_error($conn));
}

/* DATE LABEL FUNCTION */
function dateLabel($datetime) {
    $date = date("Y-m-d", strtotime($datetime));
    $today = date("Y-m-d");
    $yesterday = date("Y-m-d", strtotime("-1 day"));

    if ($date === $today) return "Today";
    if ($date === $yesterday) return "Yesterday";
    return date("d M Y", strtotime($datetime));
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Pending Lab Tests | Care Weave</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#0f172a,#1e293b);
    margin:0;
    padding:50px 20px;
}

/* PAGE TITLE */
.title{
    font-size:28px;
    font-weight:600;
    color:white;
    margin-bottom:35px;
    text-align:left;
}

/* TABLE CARD */
.table-card{
    background:white;
    border-radius:22px;
    padding:30px;
    box-shadow:0 30px 70px rgba(0,0,0,0.35);
    animation:fadeUp 0.6s ease;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:linear-gradient(90deg,#1e3a8a,#2563eb);
    color:#fff;
    padding:16px;
    font-weight:500;
    font-size:14px;
}

td{
    padding:16px;
    text-align:center;
    border-bottom:1px solid #e5e7eb;
    font-size:14px;
    color:#334155;
}

tr:hover{
    background:#f8fafc;
}

/* STATUS BADGE */
.status{
    padding:6px 16px;
    border-radius:20px;
    font-weight:600;
    background:#fef3c7;
    color:#92400e;
    font-size:13px;
}

/* EMPTY STATE */
.empty-row{
    padding:40px;
    text-align:center;
    font-size:15px;
    color:#64748b;
}

/* BACK BUTTON */
.back{
    margin-top:35px;
    display:inline-block;
    background:linear-gradient(135deg,#2563eb,#1e40af);
    color:#fff;
    padding:12px 22px;
    border-radius:12px;
    text-decoration:none;
    font-weight:500;
    transition:0.3s;
}

.back:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 25px rgba(37,99,235,0.4);
}

/* ANIMATION */
@keyframes fadeUp{
    from{
        opacity:0;
        transform:translateY(20px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}
</style>
</head>

<body>

<div class="title">⏳ Pending Lab Test Requests</div>

<div class="table-card">
<table>
<tr>
    <th>ID</th>
    <th>Appointment</th>
    <th>Patient</th>
    <th>Doctor</th>
    <th>Test</th>
    <th>Status</th>
    <th>Requested</th>
</tr>

<?php
if(mysqli_num_rows($result) === 0){
    echo "<tr><td colspan='7'>No pending lab requests</td></tr>";
}

while($row = mysqli_fetch_assoc($result)){
?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['appointment_id'] ?></td>
    <td><?= htmlspecialchars($row['patient_name']) ?></td>
    <td><?= htmlspecialchars($row['doctor_name']) ?></td>
    <td><?= htmlspecialchars($row['test_type']) ?></td>
    <td><span class="status"><?= $row['status'] ?></span></td>
    <td>
        <?= date("h:i A", strtotime($row['created_at'])) ?><br>
        <?= dateLabel($row['created_at']) ?>
    </td>
</tr>
<?php } ?>
</table>
</div>

<a href="lab_dashboard.php" class="back">← Back to Dashboard</a>

</body>
</html>
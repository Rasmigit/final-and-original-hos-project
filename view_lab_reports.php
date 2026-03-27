<?php
session_start();
include "db.php";

if(!isset($_SESSION['lab_user'])){
    header("Location: lab_login.php");
    exit();
}

$sql = "SELECT * FROM lab_reports ORDER BY uploaded_at DESC";
$result = mysqli_query($conn, $sql);

if($result === false){
    die("SQL Error: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Lab Reports | Care Weave</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
body{
    font-family:Poppins;
    background:linear-gradient(135deg,#0f172a,#1e293b);
    margin:0;
    padding:40px;
    color:#fff;
}

/* Title */
h2{
    font-size:28px;
    font-weight:600;
    margin-bottom:25px;
}

/* White table card like Pending page */
table{
    width:100%;
    border-collapse:collapse;
    background:#ffffff;
    border-radius:22px;
    overflow:hidden;
    box-shadow:0 20px 50px rgba(0,0,0,0.35);
}

/* Table cells */
th,td{
    padding:16px;
    text-align:center;
    color:#1e293b;
}

/* Blue header row */
th{
    background:linear-gradient(90deg,#2563eb,#3b82f6);
    color:#ffffff;
    font-weight:500;
}

/* Row separator */
tr:not(:last-child){
    border-bottom:1px solid #e5e7eb;
}

/* Hover effect */
tr:hover td{
    background:#f1f5ff;
}

/* View button */
a.view{
    background:linear-gradient(90deg,#2563eb,#3b82f6);
    color:#fff;
    padding:8px 16px;
    border-radius:10px;
    text-decoration:none;
    font-size:14px;
    transition:0.3s;
}

a.view:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(37,99,235,0.35);
}

/* Back button */
.back{
    display:inline-block;
    margin-top:30px;
    text-decoration:none;
    background:linear-gradient(90deg,#2563eb,#3b82f6);
    color:#fff;
    padding:12px 22px;
    border-radius:12px;
    font-weight:500;
    transition:0.3s;
}

.back:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(37,99,235,0.35);
}

/* Empty message */
.empty{
    text-align:center;
    padding:25px;
    color:#64748b;
}
</style>
</head>

<body>

<h2>📄 Completed Lab Reports</h2>

<table>
<tr>
    <th>Patient</th>
    <th>Report</th>
    <th>Date</th>
</tr>

<?php
if(mysqli_num_rows($result) === 0){
    echo "<tr><td colspan='3' class='empty'>No lab reports uploaded</td></tr>";
}

while($row = mysqli_fetch_assoc($result)){
?>
<tr>
    <td><?= htmlspecialchars($row['patient_name']) ?></td>
    <td>
        <a class="view" href="<?= htmlspecialchars($row['report_file']) ?>" target="_blank">
            View Report
        </a>
    </td>
    <td><?= date("d M Y, h:i A", strtotime($row['uploaded_at'])) ?></td>
</tr>
<?php } ?>

</table>

<a href="lab_dashboard.php" class="back">⬅ Back to Dashboard</a>

</body>
</html>
<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    header("Location: admin_login.php");
    exit();
}
include "db.php";
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard | Care Weave</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
*{
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

/* ===== DARK BACKGROUND ===== */
body{
    margin:0;
    background:linear-gradient(135deg,#0f172a,#1e293b,#0f172a);
    color:#e2e8f0;
}

/* ===== WRAPPER ===== */
.wrapper{
    max-width:1300px;
    margin:auto;
    padding:40px 30px;
}

/* ===== HEADER ===== */
.header{
    background:linear-gradient(135deg,#1e3a8a,#2563eb,#1d4ed8);
    padding:22px 30px;
    border-radius:16px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:40px;
    box-shadow:0 15px 40px rgba(37,99,235,.5);
    position:relative;
    z-index:2000;
}

.header h2{
    margin:0;
    color:white;
    font-weight:700;
}

.logout{
    background:#ef4444;
    padding:8px 16px;
    border-radius:8px;
    color:white;
    text-decoration:none;
    font-weight:600;
    transition:.3s;
}
.logout:hover{
    background:#dc2626;
}

/* ===== CARD ===== */
.card{
    background:#ffffff;
    color:#1e293b;
    padding:30px;
    border-radius:16px;
    margin-bottom:35px;
    box-shadow:0 20px 50px rgba(0,0,0,.6);
    transition:.3s;
}

.card:hover{
    transform:translateY(-4px);
}

.card h3{
    margin-top:0;
    margin-bottom:20px;
    font-size:18px;
    border-left:4px solid #3b82f6;
    padding-left:10px;
}

/* ===== TABLE ===== */
table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#1e40af;
    color:white;
    padding:12px;
    font-size:13px;
}

td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #e5e7eb;
}

tr:hover{
    background:#f3f4f6;
}

/* ===== STATUS COLORS ===== */
.pending{ color:#f59e0b; font-weight:600; }
.verified{ color:#16a34a; font-weight:600; }

/* ===== MONITOR BUTTON ===== */
.monitor-btn{
    padding:12px 24px;
    font-weight:600;
    border:none;
    border-radius:8px;
    cursor:pointer;
    color:white;
    transition:.3s;
}

/* ===== IOT ALERT BLINK ===== */
.iot-alert{
    border:2px solid #dc2626 !important;
    box-shadow:0 0 25px rgba(220,38,38,.8);
    animation:cardBlink 1s infinite;
}

@keyframes cardBlink{
    0%{ background:#ffffff; }
    50%{ background:#fee2e2; }
    100%{ background:#ffffff; }
}

/* ===== ALERT TOAST ===== */
.alert-toast{
    position:fixed;
    top:110px; /* BELOW HEADER */
    right:-400px;
    width:320px;
    background:#ffffff;
    color:#1e293b;
    padding:20px;
    border-radius:12px;
    box-shadow:0 20px 60px rgba(0,0,0,.6);
    transition:.4s ease;
    z-index:1000;
    border-left:5px solid #dc2626;
}

.alert-toast.show{
    right:30px;
}

.alert-toast h4{
    margin:0 0 8px 0;
    color:#dc2626;
}
</style>
</head>

<body>

<div class="wrapper">

<!-- HEADER -->
<div class="header">
    <h2>🛠 Admin Control Panel</h2>
    <a href="logout.php" class="logout">Logout</a>
</div>

<!-- MONITOR CONTROL -->
<div class="card">
<h3>Monitoring Control</h3>

<?php
$status = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT is_enabled FROM monitoring_settings WHERE id=1")
);
?>

<form method="post" action="toggle_monitoring.php">
    <button class="monitor-btn"
        style="background:<?= $status['is_enabled'] ? '#dc2626' : '#16a34a' ?>;">
        <?= $status['is_enabled'] ? 'Disable Monitoring' : 'Enable Monitoring' ?>
    </button>
</form>

<p style="margin-top:15px;">
Status:
<b style="color:<?= $status['is_enabled'] ? 'green' : 'red' ?>;">
<?= $status['is_enabled'] ? 'ACTIVE' : 'DISABLED' ?>
</b>
</p>
</div>

<!-- IOT MONITOR -->
<div class="card" id="iotCard">
<h3>IoT Patient Bed Monitoring</h3>

<table>
<thead>
<tr>
<th>Bed</th>
<th>Status</th>
<th>Updated</th>
</tr>
</thead>
<tbody id="bedData">
<tr><td colspan="3">Loading...</td></tr>
</tbody>
</table>
</div>

<!-- BLOOD DONORS -->
<div class="card">
<h3>Blood Donor Verification</h3>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Group</th>
<th>Mobile</th>
<th>Status</th>
</tr>

<?php
$donors = mysqli_query($conn,"SELECT * FROM blood_donors ORDER BY id DESC");
while($d=mysqli_fetch_assoc($donors)){
?>
<tr>
<td><?= $d['id'] ?></td>
<td><?= $d['full_name'] ?></td>
<td><?= $d['blood_group'] ?></td>
<td><?= $d['mobile'] ?></td>
<td class="<?= strtolower($d['verification_status']) ?>">
<?= $d['verification_status'] ?>
</td>
</tr>
<?php } ?>
</table>
</div>

<!-- PHARMACY ORDERS -->
<div class="card">
<h3>Pharmacy Orders</h3>

<table>
<tr>
<th>ID</th>
<th>Patient</th>
<th>Doctor</th>
<th>Date</th>
</tr>

<?php
$orders=mysqli_query($conn,"SELECT * FROM orders ORDER BY order_time DESC");
while($o=mysqli_fetch_assoc($orders)){
?>
<tr>
<td><?= $o['id'] ?></td>
<td><?= $o['customer'] ?></td>
<td><?= $o['doctor_name'] ?></td>
<td><?= $o['order_time'] ?></td>
</tr>
<?php } ?>
</table>
</div>

</div>

<!-- ALERT TOAST -->
<div class="alert-toast" id="alertToast">
    <h4>🚨 Movement Detected</h4>
    <p>Patient movement detected. Please check immediately.</p>
</div>

<!-- AUDIO -->
<audio id="alertSound" preload="auto">
    <source src="assets/alert.mp3" type="audio/mpeg">
</audio>

<script>
let lastStatus = "";
let soundEnabled = false;

const alertSound = document.getElementById("alertSound");
const toast = document.getElementById("alertToast");
const iotCard = document.getElementById("iotCard");

document.addEventListener("click", () => {
    soundEnabled = true;
}, { once:true });

function triggerAlert(){
    iotCard.classList.add("iot-alert");
    toast.classList.add("show");

    if(soundEnabled){
        alertSound.currentTime = 0;
        alertSound.play().catch(()=>{});
    }
}

function stopAlert(){
    iotCard.classList.remove("iot-alert");
    toast.classList.remove("show");
    alertSound.pause();
    alertSound.currentTime = 0;
}

function loadBeds(){
    fetch("fetch_bed_status.php")
    .then(res=>res.text())
    .then(data=>{
        document.getElementById("bedData").innerHTML = data;

        if(data.includes("Movement Detected") && lastStatus !== "Movement Detected"){
            lastStatus = "Movement Detected";
            triggerAlert();
        }

        if(!data.includes("Movement Detected")){
            lastStatus = "No Movement";
            stopAlert();
        }
    });
}

loadBeds();
setInterval(loadBeds,5000);
</script>

</body>
</html>
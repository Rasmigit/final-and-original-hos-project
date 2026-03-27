<?php
session_start();
include "db.php";

if (!isset($_SESSION['lab_user'])) {
    header("Location: lab_login.php");
    exit();
}

/* Fetch pending lab tests */
$tests = mysqli_query(
    $conn,
    "SELECT id, patient_name, test_type FROM lab_tests WHERE status='Pending'"
);
?>
<!DOCTYPE html>
<html>
<head>
<title>Upload Lab Report | Care Weave</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#0f172a,#1e293b);
    margin:0;
    padding:60px 20px;
}

/* CARD */
.card{
    max-width:550px;
    margin:auto;
    background:white;
    padding:40px;
    border-radius:24px;
    box-shadow:0 35px 80px rgba(0,0,0,0.35);
    animation:fadeUp 0.6s ease;
}

/* TITLE */
h2{
    color:#1e3a8a;
    margin-bottom:25px;
    font-size:24px;
}

/* LABELS */
label{
    display:block;
    margin-top:18px;
    font-weight:500;
    color:#334155;
}

/* INPUTS */
input,select,textarea{
    width:100%;
    padding:12px;
    margin-top:8px;
    border-radius:12px;
    border:1px solid #cbd5e1;
    font-size:14px;
    transition:0.3s;
}

input:focus,
select:focus,
textarea:focus{
    outline:none;
    border-color:#2563eb;
    box-shadow:0 0 0 3px rgba(37,99,235,0.15);
}

/* FILE INPUT CUSTOM LOOK */
input[type="file"]{
    background:#f8fafc;
    padding:10px;
}

/* BUTTON */
button{
    margin-top:25px;
    width:100%;
    padding:14px;
    background:linear-gradient(135deg,#2563eb,#1e40af);
    color:#fff;
    border:none;
    border-radius:14px;
    font-size:15px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:translateY(-3px);
    box-shadow:0 15px 30px rgba(37,99,235,0.4);
}

/* BACK LINK */
.back{
    display:block;
    text-align:center;
    margin-top:25px;
    text-decoration:none;
    font-weight:500;
    color:#2563eb;
    transition:0.3s;
}

.back:hover{
    text-decoration:underline;
}

/* ANIMATION */
@keyframes fadeUp{
    from{
        opacity:0;
        transform:translateY(25px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}
</style>
</head>

<body>

<div class="card">
<h2>📤 Upload Lab Report</h2>

<form action="save_report.php" method="post" enctype="multipart/form-data">

<label>Select Lab Test</label>
<select name="lab_test_id" required>
<?php while ($t = mysqli_fetch_assoc($tests)) { ?>
    <option value="<?= $t['id'] ?>">
        <?= $t['patient_name'] ?> (<?= $t['test_type'] ?>)
    </option>
<?php } ?>
</select>

<label>Upload Report (PDF / Image)</label>
<input type="file" name="report" required>

<label>Remarks</label>
<textarea name="remarks"></textarea>

<button type="submit">Upload Report</button>

</form>

<a href="lab_dashboard.php" class="back">⬅ Back to Dashboard</a>
</div>

</body>
</html>
<?php
include "db.php";

/* Check if form submitted */
if($_SERVER["REQUEST_METHOD"] !== "POST"){
    header("Location: appointments.html?error=1");
    exit();
}

/* Collect form data safely */
$name   = mysqli_real_escape_string($conn, $_POST['name']);
$phone  = mysqli_real_escape_string($conn, $_POST['phone']);
$email  = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
$doctor = mysqli_real_escape_string($conn, $_POST['doctor']);
$date   = mysqli_real_escape_string($conn, $_POST['date']);
$notes  = mysqli_real_escape_string($conn, $_POST['notes'] ?? '');
$history_type = mysqli_real_escape_string($conn, $_POST['history_type']);

/* Generate next token number */
$tokenQuery = mysqli_query($conn,"SELECT MAX(token_number) AS max_token FROM appointments");
if(!$tokenQuery){
    die("SQL Error: ".mysqli_error($conn));
}

$row = mysqli_fetch_assoc($tokenQuery);
$nextToken = ($row['max_token'] ?? 0) + 1;

/* Handle file upload (optional) */
$history_file_path = "";

if(isset($_FILES['history_file']) && $_FILES['history_file']['error'] === 0){
    $uploadDir = "uploads/";
    if(!is_dir($uploadDir)){
        mkdir($uploadDir,0777,true);
    }

    $fileName = time() . "_" . basename($_FILES['history_file']['name']);
    $targetPath = $uploadDir . $fileName;

    move_uploaded_file($_FILES['history_file']['tmp_name'],$targetPath);
    $history_file_path = $targetPath;
}

/* Insert appointment */
$insert = mysqli_query($conn,"
    INSERT INTO appointments
    (name, phone, email, doctor, date, notes, history_type, history_file, token_number, status)
    VALUES
    ('$name','$phone','$email','$doctor','$date','$notes','$history_type','$history_file_path','$nextToken','Waiting')
");

if(!$insert){
    die("Insert Error: ".mysqli_error($conn));
}

/* Redirect with success */
header("Location: appointments.html?success=1");
exit();
?>
<?php
include "db.php";

if(!isset($_GET['id'])){
    header("Location: doctor_dashboard.php");
    exit();
}

$id = (int) $_GET['id'];

mysqli_query($conn,"
    UPDATE appointments
    SET status='Completed'
    WHERE id=$id
");

header("Location: doctor_dashboard.php");
exit();
?>
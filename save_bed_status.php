<?php
include "db.php";

if(!isset($_GET['bed_number']) || !isset($_GET['status'])){
    echo "Missing parameters";
    exit;
}

$bed = intval($_GET['bed_number']);
$status = str_replace("_"," ",$_GET['status']);

/* DEBUG — show values */
error_log("BED: $bed STATUS: $status");

/* Force update without quotes for INT */
$sql = "UPDATE bed_status 
        SET status='$status', updated_at=NOW()
        WHERE bed_number=$bed";

$result = mysqli_query($conn,$sql);

if(!$result){
    echo "SQL ERROR: " . mysqli_error($conn);
    exit;
}

/* If no row updated, insert */
if(mysqli_affected_rows($conn) == 0){
    $insert = "INSERT INTO bed_status (bed_number,status,updated_at)
               VALUES ($bed,'$status',NOW())";
    mysqli_query($conn,$insert);
}

echo "OK";
?>
<?php
include "db.php";

/* 1️⃣ Check monitoring status */
$check = mysqli_query($conn,"SELECT is_enabled FROM monitoring_settings WHERE id=1");
$row = mysqli_fetch_assoc($check);

if(!$row || $row['is_enabled'] == 0){
    echo "<tr><td colspan='3'>Monitoring Disabled</td></tr>";
    exit;
}

/* 2️⃣ Fetch ALL beds (not just latest row) */
$q = mysqli_query($conn,"
    SELECT bed_number, status, updated_at
    FROM bed_status
    ORDER BY bed_number ASC
");

if(!$q || mysqli_num_rows($q)==0){
    echo "<tr><td colspan='3'>No Data</td></tr>";
    exit;
}

/* 3️⃣ Loop through each bed */
while($r = mysqli_fetch_assoc($q)){

    /* IMPORTANT: match correct status text */
    $class = ($r['status']=="Movement Detected") ? "alert-move" : "";

    echo "<tr class='$class' data-status='{$r['status']}'>";
    echo "<td>Bed {$r['bed_number']}</td>";
    echo "<td>{$r['status']}</td>";
    echo "<td>{$r['updated_at']}</td>";
    echo "</tr>";
}
?>
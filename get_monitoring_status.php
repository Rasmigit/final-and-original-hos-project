<?php
include "db.php";

$result = mysqli_query($conn,"SELECT is_enabled FROM monitoring_settings WHERE id=1");
$row = mysqli_fetch_assoc($result);

echo $row['is_enabled'];
?>
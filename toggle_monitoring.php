<?php
include "db.php";

mysqli_query($conn,"
    UPDATE monitoring_settings
    SET is_enabled = IF(is_enabled=1,0,1)
    WHERE id=1
");

header("Location: admin_dashboard.php");
exit;
?>
<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: pharmacy.html");
    exit;
}

/* ===== GET FORM DATA ===== */
$customer = $_POST['customer'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$doctor = $_POST['doctor_name'];
$items = $_POST['items'];

$prescriptionFile = NULL;

/* ===== FILE UPLOAD ===== */
if (!empty($_FILES['prescription_file']['name'])) {

    $folder = "uploads/prescriptions/";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $fileName = time() . "_" . basename($_FILES['prescription_file']['name']);
    $targetPath = $folder . $fileName;

    if (move_uploaded_file($_FILES['prescription_file']['tmp_name'], $targetPath)) {
        $prescriptionFile = $targetPath;
    }
}

/* ===== INSERT INTO ORDERS TABLE ===== */
$stmt = $conn->prepare("
    INSERT INTO orders 
    (customer, phone, address, doctor_name, items, prescription_file, order_time)
    VALUES (?, ?, ?, ?, ?, ?, NOW())
");

$stmt->bind_param("ssssss", $customer, $phone, $address, $doctor, $items, $prescriptionFile);
$stmt->execute();

/* ===== REDIRECT BACK ===== */
header("Location: pharmacy.html?success=1");
exit;
?>
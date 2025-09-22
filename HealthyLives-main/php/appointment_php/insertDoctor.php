<?php
require_once '../config.php';

$DOCN = $_POST["sDoctorname"];
$DOCNA = $_POST["sname"];
$DOCA = $_POST["sage"];
$DOCH = $_POST["sHospital"];
$DOCEM = $_POST["semail"];
$DOCP = $_POST["sphone"];
$DOCDA = $_POST["sdate"];
$DOCTI = $_POST["stime"];
$DOCRE= $_POST["sreason"];

$sql = "INSERT INTO `appointment`(`patient_name`, `age`, `mobile`, `docName`, `hospital`, `apptDate`, `apptTime`, `apptReason`) 
VALUES ('$DOCNA', '$DOCA', '$DOCP', '$DOCN', '$DOCH', '$DOCDA', '$DOCTI', '$DOCRE')";

if ($conn->query($sql)) {
    echo "Insert successful";
    header ("location: readDoctor.php");
    exit();
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>

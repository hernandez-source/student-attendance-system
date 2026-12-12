<?php
require_once '../config/db.php';

// Delete everything in the attendance table
$conn->query("DELETE FROM attendance");

$_SESSION['msg'] = "History cleared!";
header("Location: ../index.php");
exit();
?>

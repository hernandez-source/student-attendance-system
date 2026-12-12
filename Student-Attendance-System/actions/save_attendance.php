<?php
// Connect to the database
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Get the selected date
    $date = $_POST['date'];

    // Get all attendance records (student_id => status)
    $attendance = $_POST['attendance'];

    // Loop through each student
    foreach ($attendance as $student_id => $status) {

        // Convert form values to match the MySQL ENUM values
        if ($status == 'present') {
            $status = 'Present';
        } else if ($status == 'late') {
            $status = 'Late';
        } else {
            $status = 'Absent';
        }

        // Step 1: Check if attendance already exists for this student and date
        $check = $conn->prepare("SELECT student_id FROM attendance WHERE student_id = ? AND date = ?");
        $check->bind_param("is", $student_id, $date);
        $check->execute();

        // Step 2: If attendance exists, update it
        if ($check->get_result()->num_rows > 0) {

            $update = $conn->prepare("UPDATE attendance SET status = ? WHERE student_id = ? AND date = ?");
            $update->bind_param("sis", $status, $student_id, $date);
            $update->execute();

        }

        // Otherwise, create a new attendance record
        else {

            $insert = $conn->prepare("INSERT INTO attendance (student_id, date, status) VALUES (?, ?, ?)");
            $insert->bind_param("iss", $student_id, $date, $status);
            $insert->execute();

        }
    }

    // Show success message
    $_SESSION['msg'] = "Attendance saved!";

    // Return to the main page
    header("Location: ../index.php");
    exit();
}
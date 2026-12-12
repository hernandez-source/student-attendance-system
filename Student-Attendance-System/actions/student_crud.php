<?php
// Connect to the database
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];

    // --- 1. ADD NEW STUDENT ---
    if ($action == 'add') {
        $fname = $_POST['first_name'];
        $lname = $_POST['last_name'];
        $course = $_POST['course'];
        $year = $_POST['year_level'];

        $stmt = $conn->prepare("INSERT INTO students (first_name, last_name, course, year_level) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $fname, $lname, $course, $year);
        $stmt->execute();

        $_SESSION['msg'] = "Student added!";
    }

    // --- 2. EDIT EXISTING STUDENT ---
    else if ($action == 'edit') {
        $id = $_POST['student_id'];
        $fname = $_POST['first_name'];
        $lname = $_POST['last_name'];
        $course = $_POST['course'];
        $year = $_POST['year_level'];

        $stmt = $conn->prepare("UPDATE students SET first_name = ?, last_name = ?, course = ?, year_level = ? WHERE student_id = ?");
        $stmt->bind_param("sssii", $fname, $lname, $course, $year, $id);
        $stmt->execute();

        $_SESSION['msg'] = "Student updated!";
    }

    // --- 3. DELETE STUDENT ---
    else if ($action == 'delete') {
        $id = $_POST['student_id'];

        // Delete the student's attendance records first
        $stmt1 = $conn->prepare("DELETE FROM attendance WHERE student_id = ?");
        $stmt1->bind_param("i", $id);
        $stmt1->execute();

        // Then delete the student
        $stmt2 = $conn->prepare("DELETE FROM students WHERE student_id = ?");
        $stmt2->bind_param("i", $id);
        $stmt2->execute();

        $_SESSION['msg'] = "Student deleted!";
    }

    // Go back to the main page
    header("Location: ../index.php");
    exit();
}
?>

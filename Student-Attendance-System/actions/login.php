<?php
// 1. Connect to database and start session
require_once '../config/db.php';

// 2. Check if the user clicked the "Log in" button
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // 3. Prepared statement (? prevents SQL injection)
    $stmt = $conn->prepare("SELECT user_id, name, password, position FROM users WHERE name = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // 4. Verify username and password against MySQL
    if ($row = $result->fetch_assoc()) {
        if ($password === $row['password']) {
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['position'] = $row['position'];
            header("Location: ../index.php");
            exit();
        }
    }

    // 5. If wrong, save an error message and go back
    $_SESSION['login_error'] = "Wrong username or password.";
    header("Location: ../index.php");
    exit();
}
?>

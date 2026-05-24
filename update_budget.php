<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: user_login.php');
    exit();
}

include 'database_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $monthly_budget = $_POST['monthly_budget'] ?? '';

    if (!is_numeric($monthly_budget) || $monthly_budget <= 0) {
        header('Location: dashboard.php?budget_error=1');
        exit();
    }

    $stmt = $conn->prepare(
        "INSERT INTO wallet (user_id, balance, monthly_budget)
         VALUES (?, 0.00, ?)
         ON DUPLICATE KEY UPDATE monthly_budget = VALUES(monthly_budget)"
    );

    if ($stmt) {
        $stmt->bind_param('id', $user_id, $monthly_budget);
        $stmt->execute();
        $stmt->close();
    }

    header('Location: dashboard.php?budget_updated=1');
    exit();
}

header('Location: dashboard.php');
exit();

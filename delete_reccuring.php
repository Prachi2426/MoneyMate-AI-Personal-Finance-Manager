<?php

session_start();

include 'database_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}

if (isset($_GET['id'])) {

    $id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare(

        "DELETE FROM recurring_transactions
         WHERE id = ?
         AND user_id = ?"
    );

    $stmt->bind_param("ii", $id, $user_id);

    $stmt->execute();
}

header("Location: dashboard.php");
?>
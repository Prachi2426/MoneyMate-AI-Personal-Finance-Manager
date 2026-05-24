<?php

session_start();

include 'database_connection.php';

$user_id = $_SESSION['user_id'];

$amount = $_POST['amount'];

$type = $_POST['type'];

$category = $_POST['category'];

$description = $_POST['description'];

$recurrence_type = $_POST['recurrence_type'];

$next_due_date = $_POST['next_due_date'];

$stmt = $conn->prepare(

    "INSERT INTO recurring_transactions
    (user_id, amount, type, category, description,
     recurrence_type, next_due_date)

     VALUES (?, ?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param(

    "idsssss",

    $user_id,
    $amount,
    $type,
    $category,
    $description,
    $recurrence_type,
    $next_due_date
);

if ($stmt->execute()) {

    header("Location: dashboard.php");

} else {

    echo "Error: " . $stmt->error;
}
?>
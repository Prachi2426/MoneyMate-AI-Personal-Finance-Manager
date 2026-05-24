<?php
include 'database_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");

    $stmt->bind_param("sss", $username, $email, $password);

    if ($stmt->execute()) {
        $newUserId = $conn->insert_id;
        $walletStmt = $conn->prepare("INSERT IGNORE INTO wallet (user_id, balance, monthly_budget) VALUES (?, 0.00, 10000.00)");
        if ($walletStmt) {
            $walletStmt->bind_param("i", $newUserId);
            $walletStmt->execute();
            $walletStmt->close();
        }
        echo "Registration successful!";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <style>
        body{
            font-family: Arial;
            background:#f4f4f4;
        }

        .container{
            width:400px;
            margin:50px auto;
            background:white;
            padding:20px;
            border-radius:10px;
        }

        input{
            width:100%;
            padding:10px;
            margin-bottom:15px;
        }

        button{
            width:100%;
            padding:10px;
            background:#007bff;
            color:white;
            border:none;
        }
    </style>

</head>

<body>

<div class="container">

<h2>User Registration</h2>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit">Register</button>

</form>

</div>

</body>
</html>
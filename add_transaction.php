<?php
include 'database_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id = $_POST['user_id'];
    $amount = $_POST['amount'];
    $type = $_POST['type'];
    $category = $_POST['category'];
    $description = $_POST['description'];

    /* RECEIPT UPLOAD */

    $receipt = "";

    if (isset($_FILES['receipt']) &&
        $_FILES['receipt']['error'] == 0) {

        $filename = time() . "_" .
                    basename($_FILES['receipt']['name']);

        $target = "uploads/" . $filename;

        move_uploaded_file(
            $_FILES['receipt']['tmp_name'],
            $target
        );

        $receipt = $target;
    }

    // VALIDATION

    if (empty($amount) ||
        empty($type) ||
        empty($category)) {

        echo "Error: All fields are required";
        exit;
    }

    if (!is_numeric($amount) || $amount <= 0) {

        echo "Error: Amount must be a positive number";
        exit;
    }

    $receiptPath = "";

/* RECEIPT VALIDATION */

if (isset($_FILES['receipt']) && $_FILES['receipt']['error'] == 0) {

    $allowedExtensions = ['jpg', 'jpeg', 'png'];

    $fileName = $_FILES['receipt']['name'];

    $fileTmp = $_FILES['receipt']['tmp_name'];

    $fileSize = $_FILES['receipt']['size'];

    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    /* CHECK EXTENSION */

    if (!in_array($fileExtension, $allowedExtensions)) {

        die("Only JPG, JPEG, and PNG files are allowed.");

    }

    /* CHECK FILE SIZE */

    if ($fileSize > 2 * 1024 * 1024) {

        die("File size must be less than 2MB.");

    }

    /* CREATE UPLOADS FOLDER */

    if (!is_dir("uploads")) {

        mkdir("uploads", 0777, true);

    }

    /* UNIQUE FILE NAME */

    $newFileName = time() . "_" . basename($fileName);

    $receiptPath = "uploads/" . $newFileName;

    move_uploaded_file($fileTmp, $receiptPath);
}

    // INSERT TRANSACTION

    $stmt = $conn->prepare(

        "INSERT INTO transactions
        (user_id, amount, type, category, description, receipt)

        VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(

        "idssss",

        $user_id,
        $amount,
        $type,
        $category,
        $description,
        $receipt
    );

    if ($stmt->execute()) {

        header("Location: dashboard.php");
        exit;

    } else {

        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
<?php
include 'database_connection.php';
include 'header.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);

    $new_password = $_POST['new_password'];

    $confirm_password = $_POST['confirm_password'];

    /* CHECK PASSWORDS */

    if ($new_password != $confirm_password) {

        $message = "Passwords do not match.";

    } elseif (strlen($new_password) < 6) {

        $message = "Password must be at least 6 characters.";

    } else {

        /* CHECK EMAIL EXISTS */

        $stmt = $conn->prepare(
            "SELECT user_id FROM users WHERE email = ?"
        );

        $stmt->bind_param("s", $email);

        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows == 0) {

            $message = "Email not found.";

        } else {

            $hashedPassword = password_hash(
                $new_password,
                PASSWORD_DEFAULT
            );

            $updateStmt = $conn->prepare(
                "UPDATE users
                 SET password = ?
                 WHERE email = ?"
            );

            $updateStmt->bind_param(
                "ss",
                $hashedPassword,
                $email
            );

            if ($updateStmt->execute()) {

                $message = "Password reset successful.";

            } else {

                $message = "Error resetting password.";
            }

            $updateStmt->close();
        }

        $stmt->close();
    }
}
?>

<h2>Forgot Password</h2>

<?php if (!empty($message)): ?>

    <div class="alert alert-info">

        <?php echo $message; ?>

    </div>

<?php endif; ?>

<form method="POST">

    <label>Email</label>

    <input type="email"
           name="email"
           required>

    <label>New Password</label>

    <input type="password"
           name="new_password"
           required>

    <label>Confirm Password</label>

    <input type="password"
           name="confirm_password"
           required>

    <button type="submit">

        Reset Password

    </button>

</form>
<p style="margin-top:15px;">

    <a href="user_login.php"
       class="btn btn-primary">

       Back to Login

    </a>

</p>

<?php include 'footer.1.php'; ?>
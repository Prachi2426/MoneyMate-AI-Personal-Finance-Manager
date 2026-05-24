<?php
session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: user_login.php");

    exit();
}

include 'database_connection.php';
include 'header.php';

$user_id = $_SESSION['user_id'];

$message = "";

/* FETCH USER */

$stmt = $conn->prepare(
    "SELECT username, email, password
     FROM users
     WHERE user_id = ?"
);

$stmt->bind_param("i", $user_id);

$stmt->execute();

$result = $stmt->get_result();

$user = $result->fetch_assoc();

$stmt->close();

/* UPDATE PROFILE */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);

    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    /* BASIC UPDATE */

    if (empty($old_password) &&
        empty($new_password) &&
        empty($confirm_password)) {

        $stmt = $conn->prepare(
            "UPDATE users
             SET username = ?, email = ?
             WHERE user_id = ?"
        );

        $stmt->bind_param(
            "ssi",
            $username,
            $email,
            $user_id
        );

        if ($stmt->execute()) {

            $_SESSION['username'] = $username;

            $message = "Profile updated successfully.";

        } else {

            $message = "Error updating profile.";
        }

        $stmt->close();
    }

    /* PASSWORD CHANGE */

    else {

        if (!password_verify(
            $old_password,
            $user['password']
        )) {

            $message = "Old password is incorrect.";

        } elseif ($new_password != $confirm_password) {

            $message = "New passwords do not match.";

        } elseif (strlen($new_password) < 6) {

            $message = "Password must be at least 6 characters.";

        } else {

            $hashedPassword = password_hash(
                $new_password,
                PASSWORD_DEFAULT
            );

            $stmt = $conn->prepare(
                "UPDATE users
                 SET username = ?,
                     email = ?,
                     password = ?
                 WHERE user_id = ?"
            );

            $stmt->bind_param(
                "sssi",
                $username,
                $email,
                $hashedPassword,
                $user_id
            );

            if ($stmt->execute()) {

                $_SESSION['username'] = $username;

                $message = "Profile and password updated successfully.";

            } else {

                $message = "Error updating password.";
            }

            $stmt->close();
        }
    }
}
?>

<h2>My Profile</h2>

<?php if (!empty($message)): ?>

    <div class="alert alert-info">

        <?php echo $message; ?>

    </div>

<?php endif; ?>

<form method="POST">

    <label>Username</label>

    <input type="text"
           name="username"
           value="<?php echo htmlspecialchars($user['username']); ?>"
           required>

    <label>Email</label>

    <input type="email"
           name="email"
           value="<?php echo htmlspecialchars($user['email']); ?>"
           required>

    <hr>

    <h4>Change Password</h4>

    <label>Old Password</label>

    <input type="password"
           name="old_password"
           placeholder="Enter old password">

    <label>New Password</label>

    <input type="password"
           name="new_password"
           placeholder="Enter new password">

    <label>Confirm Password</label>

    <input type="password"
           name="confirm_password"
           placeholder="Confirm new password">

    <button type="submit">

        Update Profile

    </button>

</form>

<?php include 'footer.1.php'; ?>
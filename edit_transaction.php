<?php
session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: user_login.php");

    exit();
}

include 'database_connection.php';
include 'header.php';

$message = '';

$user_id = $_SESSION['user_id'];

// FETCH TRANSACTION
if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $stmt = $conn->prepare(
        "SELECT * FROM transactions 
         WHERE id = ? AND user_id = ?"
    );

    $stmt->bind_param("ii", $id, $user_id);

    $stmt->execute();

    $result = $stmt->get_result();

    $transaction = $result->fetch_assoc();

    $stmt->close();

    if (!$transaction) {

        $message = "Transaction not found.";
    }
}

// UPDATE TRANSACTION
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {

    $id = $_POST['id'];

    $amount = $_POST['amount'];

    $category = $_POST['category'];

    $description = $_POST['description'];

    // VALIDATION
    if (empty($amount) || empty($category)) {

        $message = "Error: Amount and category are required";

    } elseif (!is_numeric($amount) || $amount <= 0) {

        $message = "Error: Amount must be a positive number";

    } else {

        // UPDATE QUERY
        $stmt = $conn->prepare(
            "UPDATE transactions 
             SET amount = ?, 
                 category = ?, 
                 description = ?
             WHERE id = ? AND user_id = ?"
        );

        $stmt->bind_param(
            "dssii",
            $amount,
            $category,
            $description,
            $id,
            $user_id
        );

        if ($stmt->execute()) {

            header("Location: dashboard.php");

            exit();

        } else {

            $message = "Error updating transaction: " . $stmt->error;
        }

        $stmt->close();
    }
}

$conn->close();
?>

<h2>Edit Transaction</h2>

<?php if ($message): ?>

    <div class="alert alert-info">

        <?php echo $message; ?>

    </div>

<?php endif; ?>

<?php if (isset($transaction)): ?>

<form action="edit_transaction.php" method="POST">

    <input type="hidden"
           name="id"
           value="<?php echo $transaction['id']; ?>">

    <div class="form-group mb-3">

        <label for="amount">Amount:</label>

        <input type="number"
               step="0.01"
               id="amount"
               name="amount"
               class="form-control"
               value="<?php echo $transaction['amount']; ?>"
               required>

    </div>

    <div class="form-group mb-3">

        <label for="category">Category:</label>

        <input type="text"
               id="category"
               name="category"
               class="form-control"
               value="<?php echo htmlspecialchars($transaction['category']); ?>"
               required>

    </div>

    <div class="form-group mb-3">

        <label for="description">Description:</label>

        <input type="text"
               id="description"
               name="description"
               class="form-control"
               value="<?php echo htmlspecialchars($transaction['description']); ?>">

    </div>

    <div class="form-group mb-4">

        <label>Type:</label>

        <p>
            <?php echo $transaction['type']; ?>
            (cannot be changed)
        </p>

    </div>

    <button type="submit"
            class="btn btn-primary">

        Update Transaction

    </button>

    <a href="dashboard.php"
       class="btn btn-secondary">

        Cancel

    </a>

</form>

<?php endif; ?>

<?php include 'footer.1.php'; ?>
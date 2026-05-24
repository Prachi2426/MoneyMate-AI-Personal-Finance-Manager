**Auto-Debit Execution (`auto_debit_cron.php`)**
```php
<?php
include '../config/db_connect.php';
$today = date('Y-m-d');
$result = $conn->query("SELECT * FROM auto_debit WHERE next_due_date = '$today'");
while ($row = $result->fetch_assoc()) {
    $user_id = $row['user_id'];
    $amount = $row['amount'];
    $category = $row['category'];
    $description = $row['description'];
    $frequency = $row['frequency'];
    $conn->query("UPDATE wallet SET balance = balance - $amount WHERE user_id = $user_id");
    $conn->query("INSERT INTO transactions (user_id, amount, type, category, description) 
                  VALUES ($user_id, $amount, 'Expense', '$category', '$description')");
    $new_due_date = date('Y-m-d', strtotime("+1 $frequency"));
    $conn->query("UPDATE auto_debit SET next_due_date = '$new_due_date' WHERE id = {$row['id']}");
}
echo "Auto-debit transactions processed!";
?>
```

---
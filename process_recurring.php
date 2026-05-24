<?php

include 'database_connection.php';

function processDueRecurringTransactions($conn) {
    $query = "SELECT * FROM recurring_transactions WHERE next_due_date <= CURDATE()";
    $result = $conn->query($query);

    if (!$result) {
        return;
    }

    while ($row = $result->fetch_assoc()) {
        $intervalMap = [
            'Daily' => 'P1D',
            'Weekly' => 'P7D',
            'Monthly' => 'P1M',
            'Yearly' => 'P1Y',
        ];

        $recurrenceType = $row['recurrence_type'];
        $intervalSpec = $intervalMap[$recurrenceType] ?? 'P1M';

        $dueDate = new DateTime($row['next_due_date']);
        $today = new DateTime('today');
        $interval = new DateInterval($intervalSpec);

        while ($dueDate <= $today) {
            $transactionStmt = $conn->prepare(
                "INSERT INTO transactions
                 (user_id, amount, type, category, description, created_at)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );

            $transactionStmt->bind_param(
                "idssss",
                $row['user_id'],
                $row['amount'],
                $row['type'],
                $row['category'],
                $row['description'],
                $dueDate->format('Y-m-d H:i:s')
            );

            $transactionStmt->execute();
            $transactionStmt->close();

            $dueDate->add($interval);
        }

        $nextDueDate = $dueDate->format('Y-m-d');

        $updateStmt = $conn->prepare(
            "UPDATE recurring_transactions
             SET next_due_date = ?
             WHERE id = ?"
        );

        $updateStmt->bind_param("si", $nextDueDate, $row['id']);
        $updateStmt->execute();
        $updateStmt->close();
    }
}

if (basename(__FILE__) === basename($_SERVER['PHP_SELF'])) {
    processDueRecurringTransactions($conn);
}
?>
<?php
session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: user_login.php");
    exit();
}

include 'database_connection.php';
include 'process_recurring.php';
include 'header.php';

processDueRecurringTransactions($conn);

$user_id = $_SESSION['user_id'];

/* PAGINATION */

$limit = 10;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

$offset = ($page - 1) * $limit;

/* SEARCH + FILTER */

$search = $_GET['search'] ?? '';
$filter_type = $_GET['filter_type'] ?? '';
$sort = $_GET['sort'] ?? 'latest';

/* MAIN QUERY */

$query = "SELECT * FROM transactions WHERE user_id = ?";

$params = [$user_id];
$types = "i";

/* SEARCH */

if (!empty($search)) {

    $query .= " AND category LIKE ?";

    $searchTerm = "%" . $search . "%";

    $params[] = $searchTerm;

    $types .= "s";
}

/* FILTER */

if (!empty($filter_type)) {

    $query .= " AND type = ?";

    $params[] = $filter_type;

    $types .= "s";
}

/* SORT */

switch ($sort) {

    case 'oldest':
        $query .= " ORDER BY created_at ASC";
        break;

    case 'highest':
        $query .= " ORDER BY amount DESC";
        break;

    case 'lowest':
        $query .= " ORDER BY amount ASC";
        break;

    default:
        $query .= " ORDER BY created_at DESC";
}

/* PAGINATION */

$query .= " LIMIT ? OFFSET ?";

$params[] = $limit;
$params[] = $offset;

$types .= "ii";

/* EXECUTE */

$stmt = $conn->prepare($query);

$stmt->bind_param($types, ...$params);

$stmt->execute();

$result = $stmt->get_result();

$transactions = $result->fetch_all(MYSQLI_ASSOC);

/* TOTALS */

$summaryStmt = $conn->prepare(

    "SELECT
        SUM(CASE WHEN type='Income' THEN amount ELSE 0 END) AS totalIncome,
        SUM(CASE WHEN type='Expense' THEN amount ELSE 0 END) AS totalExpense
     FROM transactions
     WHERE user_id = ?"
);

$summaryStmt->bind_param("i", $user_id);

$summaryStmt->execute();

$summaryStmt->bind_result($totalIncome, $totalExpense);

$summaryStmt->fetch();

$summaryStmt->close();

$totalIncome = $totalIncome ?: 0;
$totalExpense = $totalExpense ?: 0;

$netBalance = $totalIncome - $totalExpense;

/* MONTHLY EXPENSE */

$monthlyStmt = $conn->prepare(

    "SELECT SUM(amount)
     FROM transactions
     WHERE user_id = ?
     AND type='Expense'
     AND MONTH(created_at)=MONTH(CURRENT_DATE())
     AND YEAR(created_at)=YEAR(CURRENT_DATE())"
);

$monthlyStmt->bind_param("i", $user_id);

$monthlyStmt->execute();

$monthlyStmt->bind_result($monthlyExpense);

$monthlyStmt->fetch();

$monthlyStmt->close();

$monthlyExpense = $monthlyExpense ?: 0;

/* WALLET */

$walletStmt = $conn->prepare(

    "SELECT monthly_budget
     FROM wallet
     WHERE user_id = ?"
);

$walletStmt->bind_param("i", $user_id);

$walletStmt->execute();

$walletStmt->bind_result($monthlyBudget);

$walletStmt->fetch();

$walletStmt->close();

$monthlyBudget = $monthlyBudget ?: 10000;

$budgetExceeded = $monthlyExpense > $monthlyBudget;

/* RECURRING TRANSACTIONS */

$recurringStmt = $conn->prepare(
    "SELECT * FROM recurring_transactions WHERE user_id = ? ORDER BY next_due_date ASC"
);

$recurringStmt->bind_param("i", $user_id);

$recurringStmt->execute();

$recurringResult = $recurringStmt->get_result();

$recurringTransactions = $recurringResult->fetch_all(MYSQLI_ASSOC);

$recurringStmt->close();

/* AI INSIGHTS */

$highestCategory = '';
$highestAmount = 0;

$categoryStmt = $conn->prepare(

    "SELECT category,
            SUM(amount) AS total

     FROM transactions

     WHERE user_id = ?
     AND type = 'Expense'

     GROUP BY category

     ORDER BY total DESC

     LIMIT 1"
);

$categoryStmt->bind_param("i", $user_id);

$categoryStmt->execute();

$categoryResult = $categoryStmt->get_result();

if ($row = $categoryResult->fetch_assoc()) {

    $highestCategory = $row['category'];
    $highestAmount = $row['total'];
}

/* CURRENT MONTH */

$currentMonthExpense = $monthlyExpense;

/* PREVIOUS MONTH */

$previousStmt = $conn->prepare(

    "SELECT SUM(amount)

     FROM transactions

     WHERE user_id = ?
     AND type='Expense'
     AND MONTH(created_at)=MONTH(CURRENT_DATE() - INTERVAL 1 MONTH)
     AND YEAR(created_at)=YEAR(CURRENT_DATE() - INTERVAL 1 MONTH)"
);

$previousStmt->bind_param("i", $user_id);

$previousStmt->execute();

$previousStmt->bind_result($previousMonthExpense);

$previousStmt->fetch();

$previousStmt->close();

$previousMonthExpense = $previousMonthExpense ?: 0;

/* PERCENT CHANGE */

$expenseChange = 0;

if ($previousMonthExpense > 0) {

    $expenseChange = (

        ($currentMonthExpense - $previousMonthExpense)

        / $previousMonthExpense

    ) * 100;
}
?>

<!-- CHART JS -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- HERO -->

<div class="dashboard-hero">

    <h2 class="hero-title">

        Welcome,
        <?php echo htmlspecialchars($_SESSION['username']); ?> 👋

    </h2>

    <p class="hero-subtitle">

        Your Personal Finance Companion

    </p>

</div>

<!-- SUMMARY CARDS -->

<div class="summary-section">

    <div class="summary-item income-card">

        <h3>Total Income</h3>

        <p class="amount">

            ₹<?php echo number_format($totalIncome, 2); ?>

        </p>

    </div>

    <div class="summary-item expense-card">

        <h3>Total Expense</h3>

        <p class="amount">

            ₹<?php echo number_format($totalExpense, 2); ?>

        </p>

    </div>

    <div class="summary-item balance-card">

        <h3>Net Balance</h3>

        <p class="amount">

            ₹<?php echo number_format($netBalance, 2); ?>

        </p>

    </div>

    <div class="summary-item budget-card">

        <h3>Monthly Budget</h3>

        <p class="amount">

            ₹<?php echo number_format($monthlyBudget, 2); ?>

        </p>

        <p class="small-text">

            Spent:
            ₹<?php echo number_format($monthlyExpense, 2); ?>

        </p>

        <?php if ($budgetExceeded): ?>

            <div class="alert alert-warning mt-2">

                ⚠ Budget exceeded

            </div>

        <?php endif; ?>

    </div>

</div>

<!-- GRID -->

<div class="dashboard-grid">

    <!-- CHART -->

    <div class="modern-card">

        <h3 class="section-title">

            Expense Analytics

        </h3>

        <canvas id="expenseChart"></canvas>

    </div>

    <!-- AI INSIGHTS -->

    <div class="modern-card">

        <h3 class="section-title">

            AI Expense Insights

        </h3>

        <div class="insight-box">

            <p>

                Highest spending category:
                <strong>

                    <?php echo htmlspecialchars($highestCategory); ?>

                </strong>

            </p>

            <p>

                Total spent:
                ₹<?php echo number_format($highestAmount, 2); ?>

            </p>

            <p>

                <?php if ($expenseChange > 0): ?>

                    Expenses increased by
                    <?php echo round($expenseChange, 1); ?>%

                <?php elseif ($expenseChange < 0): ?>

                    Expenses decreased by
                    <?php echo abs(round($expenseChange, 1)); ?>%

                <?php else: ?>

                    No major expense change detected.

                <?php endif; ?>

            </p>

        </div>

    </div>

</div>

<!-- BUDGET -->

<div class="modern-card mt-4">

    <h3 class="section-title">

        Update Monthly Budget

    </h3>

    <form action="update_budget.php" method="POST">

        <input type="number"
               name="monthly_budget"
               min="1"
               step="0.01"
               value="<?php echo number_format($monthlyBudget, 2, '.', ''); ?>"
               required>

        <button type="submit">

            Save Budget

        </button>

    </form>

</div>

<?php

/* =========================
   EXPENSE PREDICTION
========================= */

$predictionStmt = $conn->prepare(

    "SELECT AVG(monthly_total) AS avgExpense

     FROM (

        SELECT SUM(amount) AS monthly_total

        FROM transactions

        WHERE user_id = ?
        AND type = 'Expense'

        GROUP BY YEAR(created_at), MONTH(created_at)

     ) AS monthly_expenses"
);

$predictionStmt->bind_param("i", $user_id);

$predictionStmt->execute();

$predictionResult = $predictionStmt->get_result();

$predictedExpense = 0;

if ($row = $predictionResult->fetch_assoc()) {

    $predictedExpense = $row['avgExpense'] ?: 0;
}

$predictionStmt->close();

?>



<?php

/* =========================
   EXPENSE PREDICTION
========================= */

$predictionStmt = $conn->prepare(

    "SELECT AVG(monthly_total) AS avgExpense

     FROM (

        SELECT SUM(amount) AS monthly_total

        FROM transactions

        WHERE user_id = ?
        AND type = 'Expense'

        GROUP BY YEAR(created_at), MONTH(created_at)

     ) AS monthly_expenses"
);

$predictionStmt->bind_param("i", $user_id);

$predictionStmt->execute();

$predictionResult = $predictionStmt->get_result();

$predictedExpense = 0;

if ($row = $predictionResult->fetch_assoc()) {

    $predictedExpense = $row['avgExpense'] ?: 0;
}

$predictionStmt->close();

?>

<div class="summary-section">

    <div class="summary-item prediction-card">

        <h3>Expense Prediction</h3>

        <p class="amount">

            ₹<?php echo number_format($predictedExpense, 2); ?>

        </p>

        <p class="small-text">

            Estimated next month spending
            based on previous expenses

        </p>

    </div>

</div>
<!-- ADD TRANSACTION -->

<div class="modern-card mt-4">

    <h3 class="section-title">

        Add Transaction

    </h3>

    <form action="add_transaction.php"
          method="POST"
          enctype="multipart/form-data">

        <input type="hidden"
               name="user_id"
               value="<?php echo $user_id; ?>">

        <input type="number"
               step="0.01"
               name="amount"
               placeholder="Amount"
               required>

        <select name="type" required>

            <option value="Income">Income</option>

            <option value="Expense">Expense</option>

        </select>

        <select name="category" required>

    <option value="">Select Category</option>

    <option value="Food">Food</option>

    <option value="Shopping">Shopping</option>

    <option value="Bills">Bills</option>

    <option value="Travel">Travel</option>

    <option value="Salary">Salary</option>

    <option value="Entertainment">Entertainment</option>

    <option value="Healthcare">Healthcare</option>

    <option value="Education">Education</option>

    <option value="Subscriptions">Subscriptions</option>

    <option value="Investment">Investment</option>

    <option value="Other">Other</option>

</select>

        <input type="text"
               name="description"
               placeholder="Description">

        <label>Upload Receipt</label>

        <input type="file"
               name="receipt"
               accept="image/*">

        <button type="submit">

            Add Transaction

        </button>

    </form>

</div>

<!-- RECURRING TRANSACTIONS -->

<div class="modern-card mt-4">

    <h3 class="section-title">

        Add Recurring Transaction

    </h3>

    <form action="add_recurring.php" method="POST">

        <input type="hidden"
               name="user_id"
               value="<?php echo $user_id; ?>">

        <input type="number"
               step="0.01"
               name="amount"
               placeholder="Amount"
               required>

        <select name="type" required>

            <option value="Income">Income</option>
            <option value="Expense">Expense</option>

        </select>

        <select name="category" required>

    <option value="">Select Category</option>

    <option value="Food">Food</option>

    <option value="Shopping">Shopping</option>

    <option value="Bills">Bills</option>

    <option value="Travel">Travel</option>

    <option value="Salary">Salary</option>

    <option value="Entertainment">Entertainment</option>

    <option value="Healthcare">Healthcare</option>

    <option value="Education">Education</option>

    <option value="Subscriptions">Subscriptions</option>

    <option value="Investment">Investment</option>

    <option value="Other">Other</option>

</select>
               required>

        <input type="text"
               name="description"
               placeholder="Description">

        <select name="recurrence_type" required>
            <option value="Monthly">Monthly</option>
            <option value="Weekly">Weekly</option>
            <option value="Daily">Daily</option>
            <option value="Yearly">Yearly</option>
        </select>

        <label>First Due Date</label>
        <input type="date"
               name="next_due_date"
               value="<?php echo date('Y-m-d'); ?>"
               required>

        <button type="submit">

            Add Recurring Transaction

        </button>

    </form>

</div>

<div class="modern-card mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h3 class="section-title m-0">

            Recurring Transactions

        </h3>

    </div>

    <div class="table-responsive">

        <table class="table">

            <tr>
                <th>Next Due</th>
                <th>Recurrence</th>
                <th>Type</th>
                <th>Category</th>
                <th>Description</th>
                <th>Amount</th>
                <th>Action</th>
            </tr>

            <?php if (count($recurringTransactions) > 0): ?>

    <?php foreach ($recurringTransactions as $recurring): ?>

    <tr>

        <td><?php echo htmlspecialchars($recurring['next_due_date']); ?></td>

        <td><?php echo htmlspecialchars($recurring['recurrence_type']); ?></td>

        <td><?php echo htmlspecialchars($recurring['type']); ?></td>

        <td><?php echo htmlspecialchars($recurring['category']); ?></td>

        <td><?php echo htmlspecialchars($recurring['description']); ?></td>

        <td>₹<?php echo number_format($recurring['amount'], 2); ?></td>

        <td>

            <a href="delete_reccuring.php?id=<?php echo $recurring['id']; ?>"
               onclick="return confirm('Delete recurring transaction?')">

                Delete

            </a>

        </td>

    </tr>

    <?php endforeach; ?>

<?php else: ?>

    <tr>

        <td colspan="7" class="text-center">

            No recurring transactions found.

        </td>

    </tr>

<?php endif; ?>

        </table>

    </div>

</div>

<!-- FILTERS -->

<div class="modern-card mt-4">

    <h3 class="section-title">

        Filter Transactions

    </h3>

    <form method="GET">

        <select name="search">

    <option value="">All Categories</option>

    <option value="Food">Food</option>

    <option value="Shopping">Shopping</option>

    <option value="Bills">Bills</option>

    <option value="Travel">Travel</option>

    <option value="Salary">Salary</option>

    <option value="Entertainment">Entertainment</option>

    <option value="Healthcare">Healthcare</option>

    <option value="Education">Education</option>

    <option value="Subscriptions">Subscriptions</option>

    <option value="Investment">Investment</option>

    <option value="Other">Other</option>

</select>

        <select name="filter_type">

            <option value="">All</option>

            <option value="Income">Income</option>

            <option value="Expense">Expense</option>

        </select>

        <select name="sort">

            <option value="latest">Latest</option>

            <option value="oldest">Oldest</option>

            <option value="highest">Highest Amount</option>

            <option value="lowest">Lowest Amount</option>

        </select>

        <button type="submit">

            Apply Filters

        </button>

    </form>

</div>

<!-- TRANSACTIONS -->

<div class="modern-card mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h3 class="section-title m-0">

            Recent Transactions

        </h3>

        <a href="export_pdf.php"
           class="btn btn-success">

            Export PDF

        </a>

    </div>

    <div class="table-responsive">

        <table class="table">

            <tr>

                <th>Date</th>
                <th>Type</th>
                <th>Category</th>
                <th>Description</th>
                <th>Amount</th>
                <th>Receipt</th>
                <th>Action</th>

            </tr>

            <?php if (count($transactions) > 0): ?>

    <?php foreach ($transactions as $transaction): ?>

    <tr>

        <td>
            <?php echo $transaction['created_at']; ?>
        </td>

        <td>
            <?php echo $transaction['type']; ?>
        </td>

        <td>
            <?php echo htmlspecialchars($transaction['category']); ?>
        </td>

        <td>
            <?php echo htmlspecialchars($transaction['description']); ?>
        </td>

        <td>
            ₹<?php echo number_format($transaction['amount'], 2); ?>
        </td>

        <td>

            <?php if (!empty($transaction['receipt'])): ?>

                <a href="<?php echo $transaction['receipt']; ?>"
                   target="_blank">

                    View

                </a>

            <?php else: ?>

                No Receipt

            <?php endif; ?>

        </td>

        <td>

            <a href="edit_transaction.php?id=<?php echo $transaction['id']; ?>">

                Edit

            </a>

            |

            <a href="delete_transaction.php?id=<?php echo $transaction['id']; ?>"
               onclick="return confirm('Delete transaction?')">

                Delete

            </a>

        </td>

    </tr>

    <?php endforeach; ?>

<?php else: ?>

    <tr>

        <td colspan="7" class="text-center">

            No transactions found.

        </td>

    </tr>

<?php endif; ?>


        </table>

    </div>

</div>

<!-- PAGINATION -->

<div class="mt-4">

    <?php if ($page > 1): ?>

        <a href="?page=<?php echo $page - 1; ?>"
           class="btn btn-primary">

            Previous

        </a>

    <?php endif; ?>

    <a href="?page=<?php echo $page + 1; ?>"
       class="btn btn-primary">

        Next

    </a>

</div>

<!-- CHART -->

<script>

const ctx = document.getElementById('expenseChart');

new Chart(ctx, {

    type: 'doughnut',

    data: {

        labels: ['Income', 'Expense'],

        datasets: [{

            data: [

                <?php echo $totalIncome; ?>,
                <?php echo $totalExpense; ?>

            ],

            backgroundColor: [

                '#28a745',
                '#dc3545'

            ],

            borderWidth: 0

        }]
    },

    options: {

        responsive: true,
        maintainAspectRatio: true,

        plugins: {

            legend: {

                position: 'bottom'
            }
        }
    }
});

</script>

<?php include 'footer.1.php'; ?>
<?php

session_start();

require 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;

include 'database_connection.php';

$user_id = $_SESSION['user_id'];

/* FETCH TRANSACTIONS */

$stmt = $conn->prepare(

    "SELECT * FROM transactions 
     WHERE user_id = ?
     ORDER BY created_at DESC"
);

$stmt->bind_param("i", $user_id);

$stmt->execute();

$result = $stmt->get_result();

$transactions = $result->fetch_all(MYSQLI_ASSOC);

/* CREATE HTML */

$html = '

<h2 style="text-align:center;">
Expense Report
</h2>

<table border="1" width="100%" cellpadding="10" cellspacing="0">

<tr>

<th>Date</th>
<th>Type</th>
<th>Category</th>
<th>Description</th>
<th>Amount</th>

</tr>
';

foreach ($transactions as $transaction) {

    $html .= '

    <tr>

        <td>' . $transaction['created_at'] . '</td>

        <td>' . $transaction['type'] . '</td>

        <td>' . $transaction['category'] . '</td>

        <td>' . $transaction['description'] . '</td>

        <td>₹' . number_format($transaction['amount'], 2) . '</td>

    </tr>
    ';
}

$html .= '</table>';

/* GENERATE PDF */

$dompdf = new Dompdf();

$dompdf->loadHtml($html);

$dompdf->setPaper('A4', 'portrait');

$dompdf->render();

/* DOWNLOAD */

$dompdf->stream(

    "expense_report.pdf",

    array("Attachment" => true)
);
?>
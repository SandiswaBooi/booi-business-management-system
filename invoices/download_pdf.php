
<?php

// 
// AUTHENTICATION
// 

require_once __DIR__ . '/../includes/auth.php';

// 
// DATABASE CONNECTION
// 

require_once __DIR__ . '/../config/dbconnection.php';

// 
// DOMPDF LIBRARY
// 

require_once __DIR__ . '/../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// 
// VALIDATE INVOICE ID
// 

$invoice_id = $_GET['id'] ?? '';

if (!filter_var($invoice_id, FILTER_VALIDATE_INT) || (int)$invoice_id < 1) {
    die("Invalid invoice ID.");
}

$invoice_id = (int)$invoice_id;


// 
// RETRIEVE INVOICE AND CLIENT DETAILS
// 

$sql = "SELECT
            invoices.*,
            clients.client_name,
            clients.contact_person,
            clients.email,
            clients.phone,
            clients.address
        FROM invoices
        INNER JOIN clients
            ON invoices.client_id = clients.client_id
        WHERE invoices.invoice_id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $invoice_id);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Invoice not found.");
}

$invoice = $result->fetch_assoc();

$stmt->close();

// 
// RETRIEVE INVOICE ITEMS
// 

$items_sql = "SELECT
                  description,
                  quantity,
                  unit_price,
                  line_total
              FROM invoice_items
              WHERE invoice_id = ?
              ORDER BY item_id ASC";

$items_stmt = $conn->prepare($items_sql);

$items_stmt->bind_param("i", $invoice_id);

$items_stmt->execute();

$items_result = $items_stmt->get_result();

$items = $items_result->fetch_all(MYSQLI_ASSOC);

$items_stmt->close();


// 
// CONFIGURE DOMPDF
// 

$options = new Options();

$options->set('isRemoteEnabled', false);

$options->set('defaultFont', 'DejaVu Sans');

$dompdf = new Dompdf($options);

// Set paper size and orientation
$dompdf->setPaper('A4', 'portrait');


// 
// BUILD PDF INVOICE HTML
// 

$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin-bottom: 5px;
        }

        .section {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #eeeeee;
        }

        .totals {
            width: 50%;
            margin-left: auto;
        }

        .grand-total {
            font-weight: bold;
            background-color: #eeeeee;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            font-size: 10px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>BOOI BUSINESS SOLUTIONS</h1>
        <h2>INVOICE</h2>
    </div>

    <div class="section">
        <strong>Invoice Number:</strong> '
        . htmlspecialchars($invoice['invoice_number']) . '
        <br>

        <strong>Invoice Date:</strong> '
        . htmlspecialchars($invoice['invoice_date']) . '
        <br>

        <strong>Due Date:</strong> '
        . htmlspecialchars($invoice['due_date']) . '
        <br>

        <strong>Status:</strong> '
        . htmlspecialchars($invoice['status']) . '
    </div>

    <div class="section">
        <h3>Bill To:</h3>

        <strong>'
        . htmlspecialchars($invoice['client_name']) . '
        </strong><br>

        '
        . htmlspecialchars($invoice['contact_person'] ?? '') . '
        <br>

        '
        . htmlspecialchars($invoice['email'] ?? '') . '
        <br>

        '
        . htmlspecialchars($invoice['phone'] ?? '') . '
        <br>

        '
        . nl2br(htmlspecialchars($invoice['address'] ?? '')) . '
    </div>

    <h3>Services / Items</h3>

    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Line Total</th>
            </tr>
        </thead>

        <tbody>';

// 
// ADD INVOICE ITEMS TO PDF
// 

foreach ($items as $item) {

    $html .= '
        <tr>
            <td>' . htmlspecialchars($item['description']) . '</td>

            <td>' . number_format($item['quantity'], 2) . '</td>

            <td>R ' . number_format($item['unit_price'], 2) . '</td>

            <td>R ' . number_format($item['line_total'], 2) . '</td>
        </tr>
    ';

}


// 
// ADD INVOICE TOTALS
// 

$html .= '
        </tbody>
    </table>

    <table class="totals">

        <tr>
            <th>Subtotal</th>
            <td>R ' . number_format($invoice['subtotal'], 2) . '</td>
        </tr>

        <tr>
            <th>Tax Amount</th>
            <td>R ' . number_format($invoice['tax_amount'], 2) . '</td>
        </tr>

        <tr class="grand-total">
            <th>Invoice Total</th>
            <td>R ' . number_format($invoice['total_amount'], 2) . '</td>
        </tr>

    </table>

    <div class="footer">
        Thank you for doing business with Booi Business Solutions.
    </div>

</body>
</html>
';


// 
// GENERATE PDF
// 

$dompdf->loadHtml($html);

// Convert HTML into PDF
$dompdf->render();

// Generate PDF filename
$filename = $invoice['invoice_number'] . '.pdf';

// Download PDF
$dompdf->stream($filename, [
    "Attachment" => true
]);

exit;


?>

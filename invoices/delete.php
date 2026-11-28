<?php

// AUTHENTICATION

require_once __DIR__ . '/../includes/auth.php';

// DATABASE CONNECTION

require_once __DIR__ . '/../config/dbconnection.php';

// RETRIEVE INVOICE ID

$invoice_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// VALIDATE INVOICE ID

if (!$invoice_id || $invoice_id < 1) {
    die("Invalid invoice ID.");
}
// CHECK WHETHER INVOICE EXISTS

$check_invoice = $conn->prepare(
    "SELECT invoice_id, invoice_number
     FROM invoices
     WHERE invoice_id = ?"
);

$check_invoice->bind_param("i", $invoice_id);

$check_invoice->execute();

$invoice_result = $check_invoice->get_result();

if ($invoice_result->num_rows !== 1) {
    die("Invoice not found.");
}

$invoice = $invoice_result->fetch_assoc();

$check_invoice->close();
// CONFIRM INVOICE DELETION

if (!isset($_GET['confirm']) || $_GET['confirm'] !== 'yes') {

    ?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Confirm Invoice Deletion</title>
        <link rel="stylesheet" href="../assets/css/style.css">
    </head>

    <body>

        <div class="container">

            <h2>Confirm Invoice Deletion</h2>

            <p>
                Are you sure you want to delete invoice:
                <strong>
                    <?php echo htmlspecialchars($invoice['invoice_number']); ?>
                </strong>?
            </p>

            <p>This action cannot be undone.</p>

            <a href="delete.php?id=<?php echo $invoice_id; ?>&confirm=yes"
               class="action-button">
                Yes, Delete Invoice
            </a>

            <a href="index.php" class="action-button">
                Cancel
            </a>

        </div>

    </body>
    </html>

    <?php

    exit;
}
// BEGIN DATABASE TRANSACTION

$conn->begin_transaction();

try {

    // DELETE ASSOCIATED INVOICE ITEMS

    $delete_items = $conn->prepare(
        "DELETE FROM invoice_items WHERE invoice_id = ?"
    );

    $delete_items->bind_param("i", $invoice_id);

    $delete_items->execute();

    $delete_items->close();
        // DELETE INVOICE

    $delete_invoice = $conn->prepare(
        "DELETE FROM invoices WHERE invoice_id = ?"
    );

    $delete_invoice->bind_param("i", $invoice_id);

    $delete_invoice->execute();

    $delete_invoice->close();
        // COMMIT DELETION

    $conn->commit();

    // REDIRECT TO REGISTERED INVOICES

    header("Location: index.php?deleted=success");
    exit;

} catch (mysqli_sql_exception $e) {

    // ROLLBACK IF DELETION FAILS

    $conn->rollback();

    die("Unable to delete invoice. Please try again.");
}
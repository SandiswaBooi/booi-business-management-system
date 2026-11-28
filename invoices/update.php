
<?php

// AUTHENTICATION

require_once __DIR__ . '/../includes/auth.php';

// DATABASE CONNECTION

require_once __DIR__ . '/../config/dbconnection.php';

// CHECK REQUEST METHOD

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    die("Invalid request.");

}

// RETRIEVE FORM DATA

$invoice_id = filter_input(INPUT_POST, 'invoice_id', FILTER_VALIDATE_INT);

$client_id = filter_input(INPUT_POST, 'client_id', FILTER_VALIDATE_INT);

$invoice_date = $_POST['invoice_date'] ?? '';

$due_date = $_POST['due_date'] ?? '';

$items = $_POST['items'] ?? [];

// VALIDATE REQUIRED INFORMATION

if (!$invoice_id || !$client_id || empty($invoice_date) || empty($due_date) || empty($items)) {

    die("Please complete all required invoice information.");

}

// VALIDATE CLIENT

$client_check = $conn->prepare(
    "SELECT client_id FROM clients WHERE client_id = ?"
);

$client_check->bind_param("i", $client_id);

$client_check->execute();

$client_result = $client_check->get_result();

if ($client_result->num_rows !== 1) {
    die("Selected client does not exist.");
}

$client_check->close();

// VALIDATE INVOICE ITEMS

$subtotal = 0;

foreach ($items as $item) {

    $description = trim($item['description'] ?? '');

    $quantity = filter_var(
        $item['quantity'] ?? null,
        FILTER_VALIDATE_FLOAT
    );

    $unit_price = filter_var(
        $item['unit_price'] ?? null,
        FILTER_VALIDATE_FLOAT
    );

    if (
        $description === '' ||
        $quantity === false ||
        $quantity <= 0 ||
        $unit_price === false ||
        $unit_price < 0
    ) {

        die("Invalid invoice item information.");

    }

    $line_total = round($quantity * $unit_price, 2);

    $subtotal += $line_total;

}

// CALCULATE TAX AND TOTAL

$subtotal = round($subtotal, 2);

// Keep the existing invoice tax amount
$tax_check = $conn->prepare(
    "SELECT tax_amount FROM invoices WHERE invoice_id = ?"
);

$tax_check->bind_param("i", $invoice_id);

$tax_check->execute();

$tax_result = $tax_check->get_result();

if ($tax_result->num_rows !== 1) {
    die("Invoice not found.");
}

$existing_invoice = $tax_result->fetch_assoc();

$tax_check->close();

$tax_amount = (float)$existing_invoice['tax_amount'];

$total_amount = round($subtotal + $tax_amount, 2);
// VERIFY THAT SUBMITTED ITEMS BELONG TO THIS INVOICE

$existing_item_ids = [];

$item_check = $conn->prepare(
    "SELECT item_id FROM invoice_items WHERE invoice_id = ?"
);

$item_check->bind_param("i", $invoice_id);
$item_check->execute();

$item_result = $item_check->get_result();

while ($row = $item_result->fetch_assoc()) {
    $existing_item_ids[] = (int)$row['item_id'];
}

$item_check->close();

// Collect submitted item IDs
$submitted_item_ids = [];

foreach ($items as $item) {

    $item_id = filter_var(
        $item['item_id'] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$item_id || $item_id < 1) {
        die("Invalid invoice item ID.");
    }

    $submitted_item_ids[] = (int)$item_id;
}

// Compare item IDs
sort($existing_item_ids);
sort($submitted_item_ids);

if ($existing_item_ids !== $submitted_item_ids) {
    die("Invoice items do not match the original invoice.");
}

// BEGIN DATABASE TRANSACTION

$conn->begin_transaction();

try {

    // UPDATE INVOICE INFORMATION

    $update_invoice = $conn->prepare(
        "UPDATE invoices
         SET client_id = ?,
             invoice_date = ?,
             due_date = ?,
             subtotal = ?,
             total_amount = ?
         WHERE invoice_id = ?"
    );

    $update_invoice->bind_param(
        "issddi",
        $client_id,
        $invoice_date,
        $due_date,
        $subtotal,
        $total_amount,
        $invoice_id
    );

    $update_invoice->execute();

    $update_invoice->close();

        // UPDATE INVOICE ITEMS

    $update_item = $conn->prepare(
        "UPDATE invoice_items
         SET description = ?,
             quantity = ?,
             unit_price = ?,
             line_total = ?
         WHERE item_id = ?
         AND invoice_id = ?"
    );

    foreach ($items as $item) {

        $item_id = (int)$item['item_id'];
        $description = trim($item['description']);
        $quantity = (float)$item['quantity'];
        $unit_price = (float)$item['unit_price'];

        // Calculate updated line total
        $line_total = round($quantity * $unit_price, 2);

        $update_item->bind_param(
            "sdddii",
            $description,
            $quantity,
            $unit_price,
            $line_total,
            $item_id,
            $invoice_id
        );

        $update_item->execute();
    }

    $update_item->close();

        // SAVE ALL CHANGES

    $conn->commit();

    // REDIRECT TO UPDATED INVOICE

    header("Location: view.php?id=" . $invoice_id);
    exit;

} catch (mysqli_sql_exception $e) {

    // UNDO CHANGES IF SOMETHING GOES WRONG

    $conn->rollback();

    die("Unable to update invoice. Please try again.");
}

<?php

// Protect the page
require_once __DIR__ . '/../includes/auth.php';

// Connect to the database
require_once __DIR__ . '/../config/dbconnection.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: index.php");
    exit();

}

// Check that the invoice form was submitted
if (!isset($_POST['create_invoice'])) {

    header("Location: add.php");
    exit();

}

// Retrieve submitted invoice information
$client_id = $_POST['client_id'] ?? '';
$invoice_date = $_POST['invoice_date'] ?? '';
$due_date = $_POST['due_date'] ?? '';
$tax_amount = $_POST['tax_amount'] ?? '0';

// Retrieve invoice line items
$descriptions = $_POST['description'] ?? [];
$quantities = $_POST['quantity'] ?? [];
$unit_prices = $_POST['unit_price'] ?? [];


// ======================================
// VALIDATE INVOICE INFORMATION
// ======================================

// Check that a client has been selected
if (!filter_var($client_id, FILTER_VALIDATE_INT) || (int)$client_id < 1) {
    die("Please select a valid client.");
}

// Check invoice dates
$date_format = DateTime::createFromFormat('Y-m-d', $invoice_date);
$due_format = DateTime::createFromFormat('Y-m-d', $due_date);

if (
    !$date_format ||
    $date_format->format('Y-m-d') !== $invoice_date ||
    !$due_format ||
    $due_format->format('Y-m-d') !== $due_date
) {
    die("Please enter valid invoice dates.");
}

// Due date cannot be earlier than invoice date
if ($due_date < $invoice_date) {
    die("The due date cannot be earlier than the invoice date.");
}

// Validate tax amount
if (!is_numeric($tax_amount) || !is_finite((float)$tax_amount)) {
    die("Please enter a valid tax amount.");
}

$tax_amount = (float)$tax_amount;

if ($tax_amount < 0) {
    die("Tax amount cannot be negative.");
}

// Check that at least one invoice item exists
if (empty($descriptions)) {
    die("An invoice must contain at least one item.");
}

// Check that all item arrays contain the same number of entries
if (
    count($descriptions) !== count($quantities) ||
    count($descriptions) !== count($unit_prices)
) {
    die("Invalid invoice item information.");
}


// ======================================
// VERIFY SELECTED CLIENT
// ======================================

$client_id = (int)$client_id;

$client_sql = "SELECT client_id
               FROM clients
               WHERE client_id = ?
               AND status = 'Active'";

$client_stmt = $conn->prepare($client_sql);

$client_stmt->bind_param("i", $client_id);

$client_stmt->execute();

$client_result = $client_stmt->get_result();

if ($client_result->num_rows !== 1) {

    die("The selected client does not exist or is inactive.");

}

$client_stmt->close();


// ======================================
// VALIDATE ITEMS AND CALCULATE SUBTOTAL
// ======================================

$invoice_items = [];
$subtotal_cents = 0;

for ($i = 0; $i < count($descriptions); $i++) {

    // Clean the description
    $description = trim($descriptions[$i]);

    // Retrieve quantity and unit price
    $quantity = $quantities[$i];
    $unit_price = $unit_prices[$i];

    // Check description
    if ($description === '') {
        die("Every invoice item must have a description.");
    }

    // Check quantity
    if (
        !is_numeric($quantity) ||
        !is_finite((float)$quantity) ||
        (float)$quantity <= 0
    ) {
        die("Every item must have a valid quantity greater than zero.");
    }

    // Check unit price
    if (
        !is_numeric($unit_price) ||
        !is_finite((float)$unit_price) ||
        (float)$unit_price < 0
    ) {
        die("Every item must have a valid unit price.");
    }

    // Convert values to numbers
    $quantity = (float)$quantity;
    $unit_price = (float)$unit_price;

    // Calculate line total and round to cents
    $line_total = round($quantity * $unit_price, 2);

    // Store the line total as integer cents for accurate addition
    $line_total_cents = (int) round($line_total * 100);

    $subtotal_cents += $line_total_cents;

    // Store the validated item
    $invoice_items[] = [
        'description' => $description,
        'quantity' => $quantity,
        'unit_price' => $unit_price,
        'line_total' => $line_total
    ];

}

// Convert subtotal back to Rand
$subtotal = $subtotal_cents / 100;

// Calculate tax and invoice total
$tax_amount = round($tax_amount, 2);

$tax_cents = (int) round($tax_amount * 100);

$total_cents = $subtotal_cents + $tax_cents;

$total_amount = $total_cents / 100;


// ======================================
// SAVE INVOICE AND INVOICE ITEMS
// ======================================

// Generate a unique invoice number
$invoice_number = "INV-" . date("Ymd") . "-" .
                  strtoupper(bin2hex(random_bytes(4)));

// New invoices are issued immediately
$status = "Issued";

// Start database transaction
$conn->begin_transaction();

try {

    // Insert invoice information
    $invoice_sql = "INSERT INTO invoices
        (client_id, invoice_number, invoice_date, due_date,
         subtotal, tax_amount, total_amount, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $invoice_stmt = $conn->prepare($invoice_sql);

    $invoice_stmt->bind_param(
        "isssddds",
        $client_id,
        $invoice_number,
        $invoice_date,
        $due_date,
        $subtotal,
        $tax_amount,
        $total_amount,
        $status
    );

    $invoice_stmt->execute();

    // Retrieve the newly created invoice ID
    $invoice_id = $conn->insert_id;

    $invoice_stmt->close();

    // Prepare invoice item insertion
    $item_sql = "INSERT INTO invoice_items
        (invoice_id, description, quantity, unit_price, line_total)
        VALUES (?, ?, ?, ?, ?)";

    $item_stmt = $conn->prepare($item_sql);

    // Insert each invoice item
    foreach ($invoice_items as $item) {

        $description = $item['description'];
        $quantity = $item['quantity'];
        $unit_price = $item['unit_price'];
        $line_total = $item['line_total'];

        $item_stmt->bind_param(
            "isddd",
            $invoice_id,
            $description,
            $quantity,
            $unit_price,
            $line_total
        );

        $item_stmt->execute();

    }

    $item_stmt->close();

    // Commit transaction
    $conn->commit();

    // Return to invoice list
    header("Location: index.php?created=1");
    exit();

} catch (Throwable $e) {

    // Undo all database changes if something fails
    $conn->rollback();

    // Log technical details without exposing them to users
    error_log("Invoice creation failed: " . $e->getMessage());

    die("The invoice could not be saved. Please try again.");

}

?>

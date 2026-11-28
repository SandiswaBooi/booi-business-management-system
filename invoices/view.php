
<?php

// Protect the page
require_once __DIR__ . '/../includes/auth.php';

// Connect to the database
require_once __DIR__ . '/../config/dbconnection.php';

// Set page title
$page_title = "Invoice Details";

// Retrieve invoice ID from URL
$invoice_id = $_GET['id'] ?? '';

if (!filter_var($invoice_id, FILTER_VALIDATE_INT) || (int)$invoice_id < 1) {

    die("Invalid invoice ID.");

}

$invoice_id = (int)$invoice_id;


// 
// RETRIEVE INVOICE DETAILS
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
// RETRIEVE INVOICE LINE ITEMS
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

$items_stmt->close();


?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>

<?php require_once __DIR__ . '/../includes/sidebar.php'; ?>

<!-- INVOICE DETAILS -->
<div class="page-header">
    <h2>Invoice Details</h2>

    <a href="index.php" class="action-button">
        Back to Invoices
    </a>
</div>

<div class="invoice-details">

    <!-- INVOICE HEADER -->
    <div class="invoice-heading">
        <h2>BOOI BUSINESS SOLUTIONS</h2>
        <h3>INVOICE</h3>

        <p>
            Invoice Number:
            <strong>
                <?php echo htmlspecialchars($invoice['invoice_number']); ?>
            </strong>
        </p>

        <p>
            Status:
            <strong>
                <?php echo htmlspecialchars($invoice['status']); ?>
            </strong>
        </p>
    </div>

    <!-- CLIENT INFORMATION -->
    <div class="invoice-client">

        <h3>Bill To</h3>

        <p>
            <strong>
                <?php echo htmlspecialchars($invoice['client_name']); ?>
            </strong>
        </p>

        <p>
            <?php echo htmlspecialchars($invoice['contact_person'] ?? ''); ?>
        </p>

        <p>
            <?php echo htmlspecialchars($invoice['email'] ?? ''); ?>
        </p>

        <p>
            <?php echo htmlspecialchars($invoice['phone'] ?? ''); ?>
        </p>

        <p>
            <?php echo nl2br(htmlspecialchars($invoice['address'] ?? '')); ?>
        </p>

    </div>

    <!-- INVOICE DATES -->
    <div class="invoice-dates">

        <p>
            Invoice Date:
            <strong>
                <?php echo htmlspecialchars($invoice['invoice_date']); ?>
            </strong>
        </p>

        <p>
            Due Date:
            <strong>
                <?php echo htmlspecialchars($invoice['due_date']); ?>
            </strong>
        </p>

    </div>

</div>

<!-- INVOICE ITEMS TABLE -->
<div class="invoice-items-section">

    <h3>Services / Items</h3>

    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th>Quantity</th>
                <th>Unit Price (R)</th>
                <th>Line Total (R)</th>
            </tr>
        </thead>

        <tbody>

            <?php while ($item = $items_result->fetch_assoc()) : ?>

                <tr>

                    <td>
                        <?php echo htmlspecialchars($item['description']); ?>
                    </td>

                    <td>
                        <?php echo number_format($item['quantity'], 2); ?>
                    </td>

                    <td>
                        R <?php echo number_format($item['unit_price'], 2); ?>
                    </td>

                    <td>
                        R <?php echo number_format($item['line_total'], 2); ?>
                    </td>

                </tr>

            <?php endwhile; ?>

        </tbody>
    </table>

</div>

<!-- INVOICE TOTALS -->
<div class="invoice-total-section">

    <table>

        <tr>
            <th>Subtotal</th>
            <td>
                R <?php echo number_format($invoice['subtotal'], 2); ?>
            </td>
        </tr>

        <tr>
            <th>Tax Amount</th>
            <td>
                R <?php echo number_format($invoice['tax_amount'], 2); ?>
            </td>
        </tr>

        <tr class="invoice-grand-total">
            <th>Invoice Total</th>
            <td>
                R <?php echo number_format($invoice['total_amount'], 2); ?>
            </td>
        </tr>

    </table>

</div>

<!-- PRINT INVOICE -->
<div class="invoice-actions">

    <button type="button" onclick="window.print()">
        Print Invoice
    </button>

<a href="download_pdf.php?id=<?php echo $invoice['invoice_id']; ?>"
   class="action-button">
    Download PDF
</a> <a href="edit.php?id=<?php echo $invoice['invoice_id']; ?>" class="action-button">
    Edit Invoice
</a>


    <a href="index.php" class="action-button">
        Back to Invoices
    </a>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>




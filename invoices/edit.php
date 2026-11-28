
<?php

// AUTHENTICATION

require_once __DIR__ . '/../includes/auth.php';

// DATABASE CONNECTION

require_once __DIR__ . '/../config/dbconnection.php';

// PAGE TITLE

$page_title = "Edit Invoice";

// VALIDATE INVOICE ID

$invoice_id = $_GET['id'] ?? '';

if (!filter_var($invoice_id, FILTER_VALIDATE_INT) || (int)$invoice_id < 1) {

    die("Invalid invoice ID.");

}

$invoice_id = (int)$invoice_id;


// RETRIEVE EXISTING INVOICE

$sql = "SELECT *
        FROM invoices
        WHERE invoice_id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $invoice_id);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {

    die("Invoice not found.");

}

$invoice = $result->fetch_assoc();

$stmt->close();

// RETRIEVE REGISTERED CLIENTS

$clients_sql = "SELECT client_id, client_name
                FROM clients
                ORDER BY client_name ASC";

$clients_result = $conn->query($clients_sql);

$clients = $clients_result->fetch_all(MYSQLI_ASSOC);

// RETRIEVE INVOICE ITEMS

$items_sql = "SELECT *
              FROM invoice_items
              WHERE invoice_id = ?
              ORDER BY item_id ASC";

$items_stmt = $conn->prepare($items_sql);

$items_stmt->bind_param("i", $invoice_id);

$items_stmt->execute();

$items_result = $items_stmt->get_result();

$items = $items_result->fetch_all(MYSQLI_ASSOC);

$items_stmt->close();

?>


<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php require_once __DIR__ . '/../includes/sidebar.php'; ?>

<div class="page-header">
    <h2>Edit Invoice</h2>

    <a href="index.php" class="action-button">
        Back to Invoices
    </a>
</div>

<div class="form-container">

    <form action="update.php" method="POST">

        <input type="hidden"
               name="invoice_id"
               value="<?php echo $invoice['invoice_id']; ?>">

        <div class="form-group">
            <label>Invoice Number</label>

            <input type="text"
                   value="<?php echo htmlspecialchars($invoice['invoice_number']); ?>"
                   readonly>
        </div>

        <div class="form-group">
            <label>Select Client</label>

            <select name="client_id" required>

                <?php foreach ($clients as $client) : ?>

                    <option
                        value="<?php echo $client['client_id']; ?>"
                        <?php echo ($client['client_id'] == $invoice['client_id']) ? 'selected' : ''; ?>>

                        <?php echo htmlspecialchars($client['client_name']); ?>

                    </option>

                <?php endforeach; ?>

            </select>
        </div>

        <div class="form-group">
            <label>Invoice Date</label>

            <input type="date"
                   name="invoice_date"
                   value="<?php echo htmlspecialchars($invoice['invoice_date']); ?>"
                   required>
        </div>

        <div class="form-group">
            <label>Due Date</label>

            <input type="date"
                   name="due_date"
                   value="<?php echo htmlspecialchars($invoice['due_date']); ?>"
                   required>
        </div>

        
<!-- EXISTING INVOICE ITEMS -->

<div class="form-group">

    <h3>Invoice Items</h3>

    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th>Quantity</th>
                <th>Unit Price (R)</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($items as $index => $item) : ?>

                <tr>

                    <td>
                        <input
                            type="hidden"
                            name="items[<?php echo $index; ?>][item_id]"
                            value="<?php echo $item['item_id']; ?>">

                        <input
                            type="text"
                            name="items[<?php echo $index; ?>][description]"
                            value="<?php echo htmlspecialchars($item['description']); ?>"
                            required>
                    </td>

                    <td>
                        <input
                            type="number"
                            name="items[<?php echo $index; ?>][quantity]"
                            value="<?php echo $item['quantity']; ?>"
                            min="0.01"
                            step="0.01"
                            required>
                    </td>

                    <td>
                        <input
                            type="number"
                            name="items[<?php echo $index; ?>][unit_price]"
                            value="<?php echo $item['unit_price']; ?>"
                            min="0"
                            step="0.01"
                            required>
                    </td>

                </tr>

            <?php endforeach; ?>

        </tbody>
    </table>

</div>

        <button type="submit" class="submit-button">
            Update Invoice
        </button>

    </form>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

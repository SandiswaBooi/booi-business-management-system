
<?php

// Protect the page
require_once __DIR__ . '/../includes/auth.php';

// Connect to the database
require_once __DIR__ . '/../config/dbconnection.php';

// Set page title
$page_title = "Create New Invoice";

// Retrieve active clients
$clients_query = $conn->query(
    "SELECT client_id, client_name
     FROM clients
     WHERE status = 'Active'
     ORDER BY client_name ASC"
);

?>

<?php

// Load shared layout
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';

?>

<!-- CREATE INVOICE PAGE -->

<section class="page-heading">

    <h2>Create New Invoice</h2>

    <p>
        Complete the invoice details and add the services
        or products being billed to your client.
    </p>

</section>

<!-- INVOICE FORM -->

<section class="recent-invoices">

    <form action="store.php" method="POST">

<!-- INVOICE TOTALS -->

<div class="invoice-totals">

    <div class="form-group">

        <label for="subtotal">Subtotal (R)</label>

        <input
            type="text"
            id="subtotal"
            value="0.00"
            readonly
        >

    </div>

    <div class="form-group">

        <label for="tax_amount">Tax Amount (R)</label>

        <input
            type="number"
            id="tax_amount"
            name="tax_amount"
            value="0.00"
            min="0"
            step="0.01"
        >

    </div>

    <div class="form-group">

        <label for="total_amount">Invoice Total (R)</label>

        <input
            type="text"
            id="total_amount"
            value="0.00"
            readonly
        >

    </div>

</div>

<!-- SUBMIT INVOICE -->

<button type="submit" name="create_invoice">
    Save Invoice
</button>

<a href="index.php">Cancel</a>


        <!-- CLIENT SELECTION -->

        <div class="form-group">

            <label for="client_id">Select Client</label>

            <select
                id="client_id"
                name="client_id"
                required
            >

                <option value="">-- Select a Client --</option>

                <?php while ($client = $clients_query->fetch_assoc()) : ?>

                    <option value="<?php echo $client['client_id']; ?>">

                        <?php echo htmlspecialchars($client['client_name']); ?>

                    </option>

                <?php endwhile; ?>

            </select>

        </div>

        <!-- INVOICE DATE -->

        <div class="form-group">

            <label for="invoice_date">Invoice Date</label>

            <input
                type="date"
                id="invoice_date"
                name="invoice_date"
                value="<?php echo date('Y-m-d'); ?>"
                required
            >

        </div>

        <!-- DUE DATE -->

        <div class="form-group">

            <label for="due_date">Due Date</label>

            <input
                type="date"
                id="due_date"
                name="due_date"
                required
            >

        </div>

<!-- INVOICE LINE ITEMS -->

<h3>Invoice Items / Services</h3>

<table id="invoice-items-table">

    <thead>
        <tr>
            <th>Description</th>
            <th>Quantity</th>
            <th>Unit Price (R)</th>
            <th>Line Total (R)</th>
            <th>Actions</th>

        </tr>
    </thead>

    
<tbody>
    <tr>
        <td>
            <input type="text" name="description[]"
                   placeholder="Service description" required>
        </td>

        <td>
            <input type="number" name="quantity[]"
                   value="1" min="0.01" step="0.01" required>
        </td>

        <td>
            <input type="number" name="unit_price[]"
                   value="0.00" min="0" step="0.01" required>
        </td>

        <td>
            R <span class="line-total">0.00</span>
        </td>

        <td>
            <button type="button" class="remove-item-button">
                Remove
            </button>
        </td>
    </tr>
</tbody>


</table>

<button type="button" id="add-item-button">
    + Add Another Item
</button>


    </form>

</section>

<?php

// Load footer
require_once __DIR__ . '/../includes/footer.php';

?>

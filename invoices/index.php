
<?php

// Protect the Invoices page
require_once __DIR__ . '/../includes/auth.php';

// Connect to the database
require_once __DIR__ . '/../config/dbconnection.php';

// Set page title
$page_title = "Invoice Management";

// Retrieve all invoices with their client information
$invoices_query = $conn->query(
    "SELECT
        invoices.invoice_id,
        invoices.invoice_number,
        clients.client_name,
        invoices.invoice_date,
        invoices.due_date,
        invoices.total_amount,
        invoices.status
     FROM invoices
     INNER JOIN clients
        ON invoices.client_id = clients.client_id
     ORDER BY invoices.created_at DESC"
);

?>

<?php

// Load shared header and sidebar
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';

?>

<!-- INVOICE MANAGEMENT PAGE -->

<section class="page-heading">

    <h2>Invoice Management</h2>

    <p>
        Create, view and manage invoices for Booi Business Solutions clients.
    </p>

    <a href="add.php" class="action-button">
        + Create New Invoice
    </a>

</section>

<!-- INVOICE LIST -->

<section class="recent-invoices">

    <h2>Registered Invoices</h2>
    <?php if (isset($_GET['deleted']) && $_GET['deleted'] === 'success') : ?>

    <div class="alert alert-success">
        Invoice deleted successfully.
    </div>

<?php endif; ?>

    <table>

        <thead>
            <tr>
                <th>Invoice Number</th>
                <th>Client</th>
                <th>Invoice Date</th>
                <th>Due Date</th>
                <th>Total Amount</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            <?php if ($invoices_query->num_rows > 0) : ?>

                <?php while ($invoice = $invoices_query->fetch_assoc()) : ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($invoice['invoice_number']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($invoice['client_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($invoice['invoice_date']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($invoice['due_date']); ?>
                        </td>

                        <td>
                            R <?php echo number_format($invoice['total_amount'], 2); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($invoice['status']); ?>
                        </td>

                        <td>
                            <a href="view.php?id=<?php echo $invoice['invoice_id']; ?>" 
                            class="action-button">
                                View Notice
                            </a>
                            <a href="edit.php?id=<?php echo $invoice['invoice_id']; ?>" 
                            class="action-button">
                                Edit Invoice
                            </a>
                            <a href="delete.php?id=<?php echo $invoice['invoice_id']; ?>"
                            class="action-button"
                            onclick="return confirm('Are you sure you want to delete this invoice?');">
                               Delete Invoice
                            </a>
                        </td>    

                    </tr>

                <?php endwhile; ?>

            <?php else : ?>

                <tr>
                    <td colspan="6">
                        No invoices have been created yet.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</section>

<?php

// Load footer
require_once __DIR__ . '/../includes/footer.php';

?>

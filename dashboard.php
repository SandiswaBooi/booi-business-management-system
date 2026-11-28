
<?php

// Protect the dashboard
require_once __DIR__ . '/includes/auth.php';

// Connect to the database
require_once __DIR__ . '/config/dbconnection.php';

// Set the page title
$page_title = "Dashboard";


// DASHBOARD DATABASE CALCULATIONS


// Count registered clients
$client_query = $conn->query(
    "SELECT COUNT(*) AS total FROM clients"
);

$total_clients = $client_query->fetch_assoc()['total'];

// Count invoices
$invoice_query = $conn->query(
    "SELECT COUNT(*) AS total FROM invoices"
);

$total_invoices = $invoice_query->fetch_assoc()['total'];

// Calculate revenue received
$revenue_query = $conn->query(
    "SELECT COALESCE(SUM(payment_amount), 0) AS total
     FROM payments"
);

$total_revenue = $revenue_query->fetch_assoc()['total'];

// Calculate actual outstanding balances
$outstanding_query = $conn->query(
    "SELECT COALESCE(
        SUM(i.total_amount - COALESCE(p.total_paid, 0)), 0
     ) AS total
     FROM invoices i
     LEFT JOIN (
        SELECT invoice_id, SUM(payment_amount) AS total_paid
        FROM payments
        GROUP BY invoice_id
     ) p ON i.invoice_id = p.invoice_id
     WHERE i.status IN ('Issued', 'Partially Paid', 'Overdue')"
);

$total_outstanding = $outstanding_query->fetch_assoc()['total'];
// Calculate total business expenses
$expense_query = $conn->query(
    "SELECT COALESCE(SUM(amount), 0) AS total
     FROM expenses"
);

$total_expenses = $expense_query->fetch_assoc()['total'];
// Retrieve the five most recent invoices
$recent_invoices_query = $conn->query(
    "SELECT
        invoices.invoice_number,
        clients.client_name,
        invoices.invoice_date,
        invoices.total_amount,
        invoices.status
     FROM invoices
     INNER JOIN clients
        ON invoices.client_id = clients.client_id
     ORDER BY invoices.invoice_date DESC
     LIMIT 5"
);

// Retrieve the five most recent business expenses
$recent_expenses_query = $conn->query(
    "SELECT
        expenses.expense_date,
        expenses.description,
        expense_categories.category_name,
        expenses.amount,
        expenses.payment_method
     FROM expenses
     INNER JOIN expense_categories
        ON expenses.category_id = expense_categories.category_id
     ORDER BY expenses.expense_date DESC
     LIMIT 5"
);

// Load shared header
require_once __DIR__ . '/includes/header.php';

// Load sidebar
require_once __DIR__ . '/includes/sidebar.php';

?>

<!-- DASHBOARD CONTENT -->

<section class="page-heading">

    <h2>Dashboard</h2>

    <p>
        Welcome back,
        <?php echo htmlspecialchars($_SESSION['username']); ?>!
    </p>

    <p>
        Manage your clients, invoices, payments and business expenses
        from one central location.
    </p>

</section>
<!-- RECENT INVOICES SECTION -->

<section class="recent-invoices">

    <h2>Recent Invoices</h2>

    <table>

        <thead>
            <tr>
                <th>Invoice Number</th>
                <th>Client</th>
                <th>Invoice Date</th>
                <th>Amount</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

            <?php if ($recent_invoices_query->num_rows > 0) : ?>

                <?php while ($invoice = $recent_invoices_query->fetch_assoc()) : ?>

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
                            R <?php echo number_format($invoice['total_amount'], 2); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($invoice['status']); ?>
                        </td>

                    </tr>

                <?php endwhile; ?>

            <?php else : ?>

                <tr>
                    <td colspan="5">
                        No invoices have been recorded yet.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</section>


<!-- RECENT EXPENSES SECTION -->

<section class="recent-invoices">

    <h2>Recent Business Expenses</h2>

    <table>

        <thead>
            <tr>
                <th>Date</th>
                <th>Description</th>
                <th>Category</th>
                <th>Amount</th>
                <th>Payment Method</th>
            </tr>
        </thead>

        <tbody>

            <?php if ($recent_expenses_query->num_rows > 0) : ?>

                <?php while ($expense = $recent_expenses_query->fetch_assoc()) : ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($expense['expense_date']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($expense['description']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($expense['category_name']); ?>
                        </td>

                        <td>
                            R <?php echo number_format($expense['amount'], 2); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($expense['payment_method']); ?>
                        </td>

                    </tr>

                <?php endwhile; ?>

            <?php else : ?>

                <tr>
                    <td colspan="5">
                        No business expenses have been recorded yet.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</section>


<!-- QUICK ACTIONS SECTION -->

<section class="quick-actions">

    <h2>Quick Actions</h2>

    <div class="quick-actions-grid">

        <a href="clients/" class="action-button">
            Add New Client
        </a>

        <a href="invoices/" class="action-button">
            Create Invoice
        </a>

        <a href="payments/" class="action-button">
            Record Payment
        </a>

        <a href="expenses/" class="action-button">
            Record Expense
        </a>

        <a href="reports/" class="action-button">
            View Financial Reports
        </a>

    </div>

</section>



<!-- DASHBOARD SUMMARY CARDS -->

<section class="dashboard-cards">

    <div class="summary-card">
        <h3>Total Clients</h3>

        <p class="card-number">
            <?php echo $total_clients; ?>
        </p>

        <span>Registered clients</span>
    </div>

    <div class="summary-card">
        <h3>Total Invoices</h3>

        <p class="card-number">
            <?php echo $total_invoices; ?>
        </p>

        <span>Recorded invoices</span>
    </div>

    <div class="summary-card">
        <h3>Revenue Received</h3>

        <p class="card-number">
            R <?php echo number_format($total_revenue, 2); ?>
        </p>

        <span>Total payments received</span>
    </div>

    <div class="summary-card">
        <h3>Outstanding Balance</h3>

        <p class="card-number">
            R <?php echo number_format($total_outstanding, 2); ?>
        </p>

        <span>Unpaid invoice balances</span>
    </div>
    

</section>

<!-- WELCOME PANEL -->

<section class="dashboard-welcome">

    <h2>Booi Business Solutions</h2>

    <p>
        Your business management system is ready.
        Use the navigation menu to manage your business activities.
    </p>

</section>

<?php

// Load shared footer
require_once __DIR__ . '/includes/footer.php';

?>

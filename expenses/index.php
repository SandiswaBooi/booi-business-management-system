
<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/dbconnection.php';

$sql = "SELECT
            expenses.expense_id,
            expenses.expense_date,
            expenses.description,
            expenses.notes,
            expenses.payment_method,
            expenses.amount,
            expense_categories.category_name
        FROM expenses
        INNER JOIN expense_categories
        ON expenses.category_id = expense_categories.category_id
        ORDER BY expenses.expense_date DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Error retrieving expenses: " . $conn->error);
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="main-content">

    <div class="page-header">
        <h2>Expense Management</h2>

        <a href="add.php" class="btn btn-primary">
            Add Expense
        </a>
    </div>
    <?php if (isset($_GET['added']) && $_GET['added'] === 'success'): ?>
    <div class="alert alert-success">
        Expense recorded successfully.
    </div>
<?php endif; ?>

    <?php if (isset($_GET['deleted']) && $_GET['deleted'] === 'success'): ?>
        <div class="alert alert-success">
            Expense deleted successfully.
        </div>
    <?php endif; ?>
    <?php if (isset($_GET['updated']) && $_GET['updated'] === 'success'): ?>
    <div class="alert alert-success">
        Expense updated successfully.
    </div>
<?php endif; ?>

    <div class="table-container">

        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Description</th>
                    <th>Category</th>
                    <th>Additional Notes</th>
                    <th>Payment Method</th>
                    <th>Amount</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($result->num_rows > 0): ?>

                    <?php while ($expense = $result->fetch_assoc()): ?>

                        <tr>
                            <td>
                                <?= htmlspecialchars($expense['expense_date']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($expense['description']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($expense['category_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($expense['notes'] ?? '') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($expense['payment_method'] ?? '') ?>
                            </td>

                            <td>
                                R <?= number_format((float)$expense['amount'], 2) ?>
                            </td>

                            <td>
                                <a href="edit.php?id=<?= (int)$expense['expense_id'] ?>"
                                   class="btn btn-secondary">
                                    Edit
                                </a>

                                <a href="delete.php?id=<?= (int)$expense['expense_id'] ?>"
                                   class="btn btn-danger"
                                   onclick="return confirm('Are you sure you want to delete this expense?');">
                                    Delete
                                </a>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7">No expenses recorded yet.</td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

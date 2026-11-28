
<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/dbconnection.php';

$sql = "SELECT category_id, category_name
        FROM expense_categories
        ORDER BY category_name ASC";

$categories = $conn->query($sql);

if (!$categories) {
    die("Error retrieving categories: " . $conn->error);
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="main-content">

    <div class="page-header">
        <h2>Add New Expense</h2>
        <a href="index.php" class="btn btn-secondary">Back to Expenses</a>
    </div>

    <div class="form-container">

        <form action="store.php" method="POST">

            <div class="form-group">
                <label for="expense_date">Expense Date</label>
                <input type="date"
                       id="expense_date"
                       name="expense_date"
                       value="<?= date('Y-m-d') ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="category_id">Expense Category</label>

                <select id="category_id" name="category_id" required>
                    <option value="">Select Category</option>

                    <?php while ($category = $categories->fetch_assoc()): ?>
                        <option value="<?= (int)$category['category_id'] ?>">
                            <?= htmlspecialchars($category['category_name']) ?>
                        </option>
                    <?php endwhile; ?>

                </select>
            </div>

            <div class="form-group">
                <label for="description">Expense Description</label>
                <input type="text"
                       id="description"
                       name="description"
                       maxlength="255"
                       placeholder="e.g. Office stationery purchase"
                       required>
            </div>

            <div class="form-group">
                <label for="amount">Amount (ZAR)</label>
                <input type="number"
                       id="amount"
                       name="amount"
                       min="0.01"
                       step="0.01"
                       placeholder="0.00"
                       required>
            </div>

            <div class="form-group">
                <label for="payment_method">Payment Method</label>

                <select id="payment_method" name="payment_method" required>
                    <option value="">Select Payment Method</option>
                    <option value="Cash">Cash</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                    <option value="Card">Card</option>
                    <option value="EFT">EFT</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="form-group">
                <label for="notes">Additional Notes</label>
                <textarea id="notes"
                          name="notes"
                          rows="4"
                          placeholder="Enter additional information about this expense"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Save Expense
            </button>

            <a href="index.php" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

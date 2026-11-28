
<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/dbconnection.php';

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("Invalid expense ID.");
}

$expense_id = (int)$_GET['id'];

// Retrieve expense
$sql = "SELECT * FROM expenses WHERE expense_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $expense_id);
$stmt->execute();

$result = $stmt->get_result();
$expense = $result->fetch_assoc();

$stmt->close();

if (!$expense) {
    die("Expense not found.");
}

// Retrieve categories
$categories = $conn->query(
    "SELECT category_id, category_name
     FROM expense_categories
     ORDER BY category_name ASC"
);

if (!$categories) {
    die("Error retrieving categories: " . $conn->error);
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="main-content">

    <div class="page-header">
        <h2>Edit Expense</h2>

        <a href="index.php" class="btn btn-secondary">
            Back to Expenses
        </a>
    </div>

    <div class="form-container">

        <form action="update.php" method="POST">

            <input type="hidden"
                   name="expense_id"
                   value="<?= (int)$expense['expense_id'] ?>">

            <div class="form-group">
                <label for="expense_date">Expense Date</label>

                <input type="date"
                       id="expense_date"
                       name="expense_date"
                       value="<?= htmlspecialchars($expense['expense_date']) ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="category_id">Expense Category</label>

                <select id="category_id" name="category_id" required>

                    <?php while ($category = $categories->fetch_assoc()): ?>

                        <option value="<?= (int)$category['category_id'] ?>"
                            <?= $expense['category_id'] == $category['category_id'] ? 'selected' : '' ?>>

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
                       value="<?= htmlspecialchars($expense['description']) ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="amount">Amount (ZAR)</label>

                <input type="number"
                       id="amount"
                       name="amount"
                       min="0.01"
                       step="0.01"
                       value="<?= htmlspecialchars($expense['amount']) ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="payment_method">Payment Method</label>

                <select id="payment_method"
                        name="payment_method"
                        required>

                    <?php
                    $methods = ['Cash', 'Bank Transfer', 'Card', 'EFT', 'Other'];
                    ?>

                    <?php foreach ($methods as $method): ?>

                        <option value="<?= htmlspecialchars($method) ?>"
                            <?= $expense['payment_method'] === $method ? 'selected' : '' ?>>

                            <?= htmlspecialchars($method) ?>

                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <div class="form-group">
                <label for="notes">Additional Notes</label>

                <textarea id="notes"
                          name="notes"
                          rows="4"><?= htmlspecialchars($expense['notes'] ?? '') ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Update Expense
            </button>

            <a href="index.php" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

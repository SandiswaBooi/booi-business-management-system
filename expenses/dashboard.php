
<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/dbconnection.php';

// 1. Calculate total expenses
$total_sql = "SELECT
                COUNT(*) AS total_transactions,
                COALESCE(SUM(amount), 0) AS total_expenses,
                COALESCE(AVG(amount), 0) AS average_expense
              FROM expenses";

$total_result = $conn->query($total_sql);

if (!$total_result) {
    die("Error retrieving expense totals: " . $conn->error);
}

$totals = $total_result->fetch_assoc();

$total_transactions = (int)$totals['total_transactions'];
$total_expenses = (float)$totals['total_expenses'];
$average_expense = (float)$totals['average_expense'];

// 2. Calculate current month's expenses
$month_sql = "SELECT COALESCE(SUM(amount), 0) AS monthly_expenses
              FROM expenses
              WHERE MONTH(expense_date) = MONTH(CURDATE())
              AND YEAR(expense_date) = YEAR(CURDATE())";

$month_result = $conn->query($month_sql);

if (!$month_result) {
    die("Error retrieving monthly expenses: " . $conn->error);
}

$month_data = $month_result->fetch_assoc();
$monthly_expenses = (float)$month_data['monthly_expenses'];

// 3. Retrieve expenses by category
$category_sql = "SELECT
                    expense_categories.category_name,
                    COALESCE(SUM(expenses.amount), 0) AS category_total
                 FROM expense_categories
                 LEFT JOIN expenses
                 ON expense_categories.category_id = expenses.category_id
                 GROUP BY expense_categories.category_id,
                          expense_categories.category_name
                 ORDER BY category_total DESC";

$category_result = $conn->query($category_sql);

if (!$category_result) {
    die("Error retrieving category totals: " . $conn->error);
}

// 4. Retrieve the six most recent expenses
$recent_sql = "SELECT
                    expenses.expense_date,
                    expenses.description,
                    expenses.amount,
                    expense_categories.category_name
               FROM expenses
               INNER JOIN expense_categories
               ON expenses.category_id = expense_categories.category_id
               ORDER BY expenses.expense_date DESC,
                        expenses.expense_id DESC
               LIMIT 6";

$recent_result = $conn->query($recent_sql);

if (!$recent_result) {
    die("Error retrieving recent expenses: " . $conn->error);
}
// 5. Retrieve monthly expenses for the last six months

$trend_sql = "SELECT
                DATE_FORMAT(expense_date, '%Y-%m') AS expense_month,
                SUM(amount) AS monthly_total
              FROM expenses
              WHERE expense_date >= DATE_SUB(
                  DATE_FORMAT(CURDATE(), '%Y-%m-01'),
                  INTERVAL 5 MONTH
              )
              AND expense_date < DATE_ADD(
                  DATE_FORMAT(CURDATE(), '%Y-%m-01'),
                  INTERVAL 1 MONTH
              )
              GROUP BY DATE_FORMAT(expense_date, '%Y-%m')
              ORDER BY expense_month ASC";

$trend_result = $conn->query($trend_sql);

if (!$trend_result) {
    die("Error retrieving monthly trends: " . $conn->error);
}

$monthly_trends = [];

while ($trend = $trend_result->fetch_assoc()) {
    $monthly_trends[] = $trend;
}


$max_monthly_total = 0;

foreach ($monthly_trends as $trend) {
    $max_monthly_total = max(
        $max_monthly_total,
        (float)$trend['monthly_total']
    );
}

?>

<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="main-content">

    <div class="page-header">
        <h2>Expense Dashboard</h2>

        <a href="add.php" class="btn btn-primary">
            + Add Expense
        </a>
    </div>

    <div class="dashboard-cards">

        <!-- Total Expenses -->
        <div class="dashboard-card">
            <div class="card-info">
                <h4>Total Expenses</h4>
                <h2>R <?= number_format($total_expenses, 2) ?></h2>
            </div>
        </div>

        <!-- Monthly Expenses -->
        <div class="dashboard-card">
            <div class="card-info">
                <h4>This Month</h4>
                <h2>R <?= number_format($monthly_expenses, 2) ?></h2>
            </div>
        </div>

        <!-- Total Transactions -->
        <div class="dashboard-card">
            <div class="card-info">
                <h4>Total Transactions</h4>
                <h2><?= number_format($total_transactions) ?></h2>
            </div>
        </div>

        <!-- Average Expense -->
        <div class="dashboard-card">
            <div class="card-info">
                <h4>Average Expense</h4>
                <h2>R <?= number_format($average_expense, 2) ?></h2>
            </div>
        </div>

    </div>

<!-- Expenses by Category -->

<div class="dashboard-section">

    <div class="section-header">
        <h3>Expenses by Category</h3>
    </div>

    <div class="table-container">

        <table>
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Total Expenses</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($category_result->num_rows > 0): ?>

                    <?php while ($category = $category_result->fetch_assoc()): ?>

                        <tr>
                            <td>
                                <?= htmlspecialchars($category['category_name']) ?>
                            </td>

                            <td>
                                R <?= number_format((float)$category['category_total'], 2) ?>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="2">No expense categories available.</td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>

<!-- Recent Expenses -->

<div class="dashboard-section">

    <div class="section-header">
        <h3>Recent Expenses</h3>

        <a href="index.php" class="btn btn-secondary">
            View All Expenses
        </a>
    </div>

    <div class="table-container">

        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Description</th>
                    <th>Category</th>
                    <th>Amount</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($recent_result->num_rows > 0): ?>

                    <?php while ($recent = $recent_result->fetch_assoc()): ?>

                        <tr>
                            <td>
                                <?= htmlspecialchars($recent['expense_date']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($recent['description']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($recent['category_name']) ?>
                            </td>

                            <td>
                                R <?= number_format((float)$recent['amount'], 2) ?>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4">No expenses recorded yet.</td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>
<div class="dashboard-section">

    <div class="section-header">
        <h3>Monthly Expense Trends</h3>
    </div>

    <?php if (!empty($monthly_trends)): ?>

        <div class="expense-trend-chart">

            <?php foreach ($monthly_trends as $trend):

                $month_total = (float)$trend['monthly_total'];

                $bar_width = $max_monthly_total > 0
                    ? ($month_total / $max_monthly_total) * 100
                    : 0;

            ?>

                <div class="trend-row">

                    <div class="trend-label">
                        <?= htmlspecialchars(date('M Y', strtotime($trend['expense_month'] . '-01'))) ?>
                    </div>

                    <div class="trend-bar-container">
                        <div
                            class="trend-bar"
                            style="width: <?= number_format($bar_width, 2, '.', '') ?>%;">
                        </div>
                    </div>

                    <div class="trend-amount">
                        R <?= number_format($month_total, 2) ?>
                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <p>No expenses recorded in the last six months.</p>

    <?php endif; ?>

</div>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

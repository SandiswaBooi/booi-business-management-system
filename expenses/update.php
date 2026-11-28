
<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/dbconnection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Collect submitted data
$expense_id = filter_input(INPUT_POST, 'expense_id', FILTER_VALIDATE_INT);
$expense_date = $_POST['expense_date'] ?? '';
$category_id = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
$description = trim($_POST['description'] ?? '');
$amount = $_POST['amount'] ?? '';
$payment_method = trim($_POST['payment_method'] ?? '');
$notes = trim($_POST['notes'] ?? '');

// Validate required fields
if (
    !$expense_id ||
    !$category_id ||
    $expense_date === '' ||
    $description === '' ||
    !is_numeric($amount) ||
    (float)$amount <= 0 ||
    $payment_method === ''
) {
    die("Please provide valid information for all required fields.");
}

// Check that the expense exists
$check = $conn->prepare(
    "SELECT expense_id FROM expenses WHERE expense_id = ?"
);

$check->bind_param("i", $expense_id);
$check->execute();

if ($check->get_result()->num_rows === 0) {
    $check->close();
    die("Expense not found.");
}

$check->close();

// Check that the category exists
$category_check = $conn->prepare(
    "SELECT category_id FROM expense_categories WHERE category_id = ?"
);

$category_check->bind_param("i", $category_id);
$category_check->execute();

if ($category_check->get_result()->num_rows === 0) {
    $category_check->close();
    die("Invalid expense category.");
}

$category_check->close();

// Update expense
$sql = "UPDATE expenses
        SET category_id = ?,
            expense_date = ?,
            description = ?,
            amount = ?,
            payment_method = ?,
            notes = ?
        WHERE expense_id = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$amount = (float)$amount;

$stmt->bind_param(
    "issdssi",
    $category_id,
    $expense_date,
    $description,
    $amount,
    $payment_method,
    $notes,
    $expense_id
);

if ($stmt->execute()) {

    $stmt->close();

    header('Location: index.php?updated=success');
    exit;

} else {

    die("Error updating expense: " . $stmt->error);

}

?>


<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/dbconnection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: add.php');
    exit;
}

// Collect form data
$expense_date = $_POST['expense_date'] ?? '';
$category_id = (int)($_POST['category_id'] ?? 0);
$description = trim($_POST['description'] ?? '');
$amount = $_POST['amount'] ?? '';
$payment_method = trim($_POST['payment_method'] ?? '');
$notes = trim($_POST['notes'] ?? '');

// Validate required fields
if (
    empty($expense_date) ||
    $category_id <= 0 ||
    $description === '' ||
    !is_numeric($amount) ||
    (float)$amount <= 0 ||
    $payment_method === ''
) {
    die("Please complete all required fields with valid information.");
}

// Confirm category exists
$category_check = $conn->prepare(
    "SELECT category_id FROM expense_categories WHERE category_id = ?"
);

$category_check->bind_param("i", $category_id);
$category_check->execute();

$category_result = $category_check->get_result();

if ($category_result->num_rows === 0) {
    die("Invalid expense category selected.");
}

$category_check->close();

// Insert expense
$sql = "INSERT INTO expenses
        (category_id, expense_date, description, amount, payment_method, notes)
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database error: " . $conn->error);
}

$amount = (float)$amount;

$stmt->bind_param(
    "issdss",
    $category_id,
    $expense_date,
    $description,
    $amount,
    $payment_method,
    $notes
);

if ($stmt->execute()) {

    $stmt->close();

    header('Location: index.php?added=success');
    exit;

} else {

    die("Error saving expense: " . $stmt->error);

}

?>

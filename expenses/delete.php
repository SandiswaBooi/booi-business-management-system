
<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/dbconnection.php';

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("Invalid expense ID.");
}

$expense_id = (int)$_GET['id'];

// Check whether expense exists
$check = $conn->prepare(
    "SELECT expense_id, description
     FROM expenses
     WHERE expense_id = ?"
);

$check->bind_param("i", $expense_id);
$check->execute();

$result = $check->get_result();
$expense = $result->fetch_assoc();

$check->close();

if (!$expense) {
    die("Expense not found.");
}

// Delete expense
$stmt = $conn->prepare(
    "DELETE FROM expenses WHERE expense_id = ?"
);

$stmt->bind_param("i", $expense_id);

if ($stmt->execute()) {
    $stmt->close();

    header('Location: index.php?deleted=success');
    exit;
}

die("Error deleting expense: " . $stmt->error);

?>

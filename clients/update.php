
<?php

// Protect the page
require_once __DIR__ . '/../includes/auth.php';

// Connect to the database
require_once __DIR__ . '/../config/dbconnection.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

// Retrieve submitted information
$client_id = filter_input(INPUT_POST, 'client_id', FILTER_VALIDATE_INT);

$client_name = trim($_POST['client_name'] ?? '');
$contact_person = trim($_POST['contact_person'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');

// Validate required fields
if (!$client_id || $client_id < 1 || $client_name === '') {
    die("Invalid client information.");
}

// Prepare update statement
$sql = "UPDATE clients
        SET client_name = ?,
            contact_person = ?,
            email = ?,
            phone = ?,
            address = ?
        WHERE client_id = ?";

$stmt = $conn->prepare($sql);

// Bind parameters
$stmt->bind_param(
    "sssssi",
    $client_name,
    $contact_person,
    $email,
    $phone,
    $address,
    $client_id
);

// Execute update
if ($stmt->execute()) {

    header("Location: index.php");
    exit();

} else {

    echo "Error updating client: " . htmlspecialchars($stmt->error);

}

// Close statement
$stmt->close();

?>

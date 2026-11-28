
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

// Retrieve and clean form data
$client_name = trim($_POST['client_name'] ?? '');
$contact_person = trim($_POST['contact_person'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');

// Validate required client name
if ($client_name === '') {
    die("Client name is required.");
}

// Prepare SQL statement
$sql = "INSERT INTO clients
        (client_name, contact_person, email, phone, address)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

// Bind form values
$stmt->bind_param(
    "sssss",
    $client_name,
    $contact_person,
    $email,
    $phone,
    $address
);

// Execute query
if ($stmt->execute()) {

    // Redirect after successful registration
    header("Location: index.php");
    exit();

} else {

    echo "Error registering client: " . htmlspecialchars($stmt->error);

}

// Close statement
$stmt->close();

?>

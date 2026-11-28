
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

// Retrieve client ID
$client_id = filter_input(
    INPUT_POST,
    'client_id',
    FILTER_VALIDATE_INT
);

// Validate client ID
if (!$client_id || $client_id < 1) {
    header("Location: index.php");
    exit();
}

// Deactivate the client
$sql = "UPDATE clients
        SET status = 'Inactive'
        WHERE client_id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $client_id);

// Execute query
if ($stmt->execute()) {

    header("Location: index.php");
    exit();

} else {

    echo "Error deactivating client: "
         . htmlspecialchars($stmt->error);

}

$stmt->close();

?>

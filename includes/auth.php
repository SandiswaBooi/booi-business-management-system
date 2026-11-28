
<?php

// Start the session if one has not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check whether the administrator is logged in
if (!isset($_SESSION['user_id'])) {

    // Redirect unauthorised visitors to login
    header("Location: /Business%20Management%20and%20Invoicing%20System/login.php");
    exit();

}

?>

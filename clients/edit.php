
<?php

// Protect the page
require_once __DIR__ . '/../includes/auth.php';

// Connect to the database
require_once __DIR__ . '/../config/dbconnection.php';

// Get the client ID from the URL
$client_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Validate the client ID
if (!$client_id || $client_id < 1) {
    header("Location: index.php");
    exit();
}

// Retrieve the selected client
$sql = "SELECT * FROM clients WHERE client_id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $client_id);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header("Location: index.php");
    exit();
}

$client = $result->fetch_assoc();

$stmt->close();

// Set page title
$page_title = "Edit Client";

?>

<?php

// Load shared layout
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';

?>

<!-- EDIT CLIENT PAGE -->

<section class="page-heading">

    <h2>Edit Client Details</h2>

    <p>Update the information for this registered client.</p>

</section>

<!-- EDIT CLIENT FORM -->

<section class="recent-invoices">

    <form action="update.php" method="POST">

        <input
            type="hidden"
            name="client_id"
            value="<?php echo $client['client_id']; ?>"
        >

        <div class="form-group">

            <label for="client_name">Client / Business Name</label>

            <input
                type="text"
                id="client_name"
                name="client_name"
                value="<?php echo htmlspecialchars($client['client_name']); ?>"
                required
            >

        </div>

        <div class="form-group">

            <label for="contact_person">Contact Person</label>

            <input
                type="text"
                id="contact_person"
                name="contact_person"
                value="<?php echo htmlspecialchars($client['contact_person'] ?? ''); ?>"
            >

        </div>

        <div class="form-group">

            <label for="email">Email Address</label>

            <input
                type="email"
                id="email"
                name="email"
                value="<?php echo htmlspecialchars($client['email'] ?? ''); ?>"
            >

        </div>

        <div class="form-group">

            <label for="phone">Phone Number</label>

            <input
                type="tel"
                id="phone"
                name="phone"
                value="<?php echo htmlspecialchars($client['phone'] ?? ''); ?>"
            >

        </div>

        <div class="form-group">

            <label for="address">Physical Address</label>

            <textarea
                id="address"
                name="address"
                rows="4"
            ><?php echo htmlspecialchars($client['address'] ?? ''); ?></textarea>

        </div>

        <button type="submit" name="update_client">
            Save Changes
        </button>

        <a href="index.php">Cancel</a>

    </form>

</section>

<?php

// Load footer
require_once __DIR__ . '/../includes/footer.php';

?>

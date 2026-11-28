
<?php

// Protect the page
require_once __DIR__ . '/../includes/auth.php';

// Connect to the database
require_once __DIR__ . '/../config/dbconnection.php';

// Set page title
$page_title = "Add New Client";

?>

<?php

// Load shared header and sidebar
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';

?>

<!-- ADD CLIENT PAGE -->

<section class="page-heading">

    <h2>Register New Client</h2>

    <p>Enter the client's information below.</p>

</section>

<!-- CLIENT REGISTRATION FORM -->

<section class="recent-invoices">

    <form action="store.php" method="POST">

        <div class="form-group">

            <label for="client_name">Client / Business Name</label>

            <input
                type="text"
                id="client_name"
                name="client_name"
                required
            >

        </div>

        <div class="form-group">

            <label for="contact_person">Contact Person</label>

            <input
                type="text"
                id="contact_person"
                name="contact_person"
            >

        </div>

        <div class="form-group">

            <label for="email">Email Address</label>

            <input
                type="email"
                id="email"
                name="email"
            >

        </div>

        <div class="form-group">

            <label for="phone">Phone Number</label>

            <input
                type="tel"
                id="phone"
                name="phone"
            >

        </div>

        <div class="form-group">

            <label for="address">Physical Address</label>

            <textarea
                id="address"
                name="address"
                rows="4"
            ></textarea>

        </div>

        <button type="submit" name="add_client">
            Register Client
        </button>

        <a href="index.php">Cancel</a>

    </form>

</section>

<?php

// Load footer
require_once __DIR__ . '/../includes/footer.php';

?>

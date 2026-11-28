
<?php

// Protect the Clients page
require_once __DIR__ . '/../includes/auth.php';

// Connect to the database
require_once __DIR__ . '/../config/dbconnection.php';

// Set the page title
$page_title = "Client Management";

// Search clients
$search = trim($_GET['search'] ?? '');

$sql = "SELECT
            client_id,
            client_name,
            contact_person,
            email,
            phone,
            status
        FROM clients
        WHERE client_name LIKE ?
           OR contact_person LIKE ?
           OR email LIKE ?
           OR phone LIKE ?
        ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);

$search_term = "%" . $search . "%";

$stmt->bind_param(
    "ssss",
    $search_term,
    $search_term,
    $search_term,
    $search_term
);

$stmt->execute();

$clients_query = $stmt->get_result();


?>

<?php

// Load the shared page header
require_once __DIR__ . '/../includes/header.php';

// Load the sidebar navigation
require_once __DIR__ . '/../includes/sidebar.php';

?>

<!-- CLIENT MANAGEMENT PAGE -->

<section class="page-heading">

    <h2>Client Management</h2>

    <p>
        Manage your Booi Business Solutions clients.
        View and maintain client information.
    </p>

<a href="add.php" class="action-button">
    + Add New Client
</a>


</section>

<!-- CLIENT LIST -->

<section class="recent-invoices">

    <h2>Registered Clients</h2>

<!-- CLIENT SEARCH FORM -->

<form method="GET" action="index.php" class="search-form">

    <input
        type="text"
        name="search"
        placeholder="Search by client name, contact person, email or phone..."
        value="<?php echo htmlspecialchars($search); ?>"
    >

    <button type="submit">
        Search
    </button>

    <a href="index.php" class="action-button">
        Clear Search
    </a>

</form>


    <table>

        <thead>
            <tr>
                <th>Client ID</th>
                <th>Client Name</th>
                <th>Contact Person</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            <?php if ($clients_query->num_rows > 0) : ?>

                <?php while ($client = $clients_query->fetch_assoc()) : ?>

                    <tr>

                        <td>
                            <?php echo $client['client_id']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($client['client_name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($client['contact_person'] ?? ''); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($client['email'] ?? ''); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($client['phone'] ?? ''); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($client['status']); ?>
                        </td>

                        <td>
                           <?php echo htmlspecialchars($client['status']); ?>
                        </td>

                        <td>
                             <a href="edit.php?id=<?php echo $client['client_id']; ?>"
                              class="action-button">
                                   Edit
                            </a>
                        </td>

                    </tr>
                   
<?php if ($client['status'] === 'Active') : ?>

    <form action="deactivate.php" method="POST"
          onsubmit="return confirm('Are you sure you want to deactivate this client?');">

        <input
            type="hidden"
            name="client_id"
            value="<?php echo $client['client_id']; ?>"
        >

        <button type="submit" name="deactivate_client">
            Deactivate
        </button>

    </form>

<?php else : ?>

    <form action="reactivate.php" method="POST">

        <input
            type="hidden"
            name="client_id"
            value="<?php echo $client['client_id']; ?>"
        >

        <button type="submit" name="reactivate_client">
            Reactivate
        </button>

    </form>

<?php endif; ?>


                <?php endwhile; ?>

            <?php else : ?>

                <tr>
                    <td colspan="7">
                        No clients have been registered yet.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</section>

<?php

// Load the shared footer
require_once __DIR__ . '/../includes/footer.php';

?>

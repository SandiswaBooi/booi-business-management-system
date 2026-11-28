
<?php
$page_title = $page_title ?? "Dashboard";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo htmlspecialchars($page_title); ?>
        | Booi Business Solutions
    </title>

    <link rel="stylesheet"
          href="/Business%20Management%20and%20Invoicing%20System/assets/css/style.css">
</head>

<body>

    <div class="app-container">

        <!-- TOP HEADER -->
        <header class="top-header">

            <div class="business-brand">
                <h1>Booi Business Solutions</h1>
                <p>Business Management System</p>
            </div>

            <div class="admin-profile">
                <span>Administrator:</span>

                <strong>
                    <?php
                    echo htmlspecialchars($_SESSION['username'] ?? 'Admin');
                    ?>
                </strong>
            </div>

        </header>

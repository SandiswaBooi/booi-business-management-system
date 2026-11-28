

<?php

session_start();

require_once __DIR__ . '/config/dbconnection.php';

$error = "";

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("s", $username);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            header("Location: dashboard.php");
            exit();

        } else {

            $error = "Incorrect username or password.";

        }

    } else {

        $error = "Incorrect username or password.";

    }

    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administrator Login | Booi Business Solutions</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <div class="login-container">

        <div class="login-box">

            <h1>Booi Business Solutions</h1>

            <h2>Administrator Login</h2>

            <p>Please enter your login details to continue.</p>
            <?php if (!empty($error)) : ?>
               <p style="color: red;">
                   <?php echo htmlspecialchars($error); ?>
               </p>
           <?php endif; ?>

            <form action="" method="POST">

                <div class="form-group">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Enter your username"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >
                </div>

                <button type="submit" name="login">
                    Login
                </button>

            </form>

        </div>

    </div>

</body>
</html>

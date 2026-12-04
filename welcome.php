
<?php

require_once 'database.php';

$error = '';
$success = '';
$email = '';

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($email === '' || $password === '') {
        $error = 'All fields are required.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';

    } else {

        $stmt = $conn->prepare(
            "SELECT fullname, password FROM users WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $success = 'Login successful!';
        } else {
            $error = 'Invalid email or password.';
        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SNAP | Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <img src="logo.png" alt="SNAP Logo" class="logo">

    <div class="container">

        <h1>Welcome Back!</h1>
        <p class="subtitle">Log in to continue your best moments.</p>

        <?php if ($error !== ''): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <?php if ($success !== ''): ?>
            <p class="success"><?php echo htmlspecialchars($success); ?></p>
        <?php endif; ?>

        <form action="welcome.php" method="POST" novalidate>

            <label for="email">Email</label>
            <input type="email" name="email" id="email"
                value="<?php echo htmlspecialchars($email); ?>"
                required>

            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>

            <button type="submit" name="login">Login</button>

        </form>

        <p class="navigation">
            Don't have an account?
            <a href="register.php">Sign Up</a>
        </p>

    </div>

    <footer>Capture. Share. Connect.</footer>

</body>
</html>

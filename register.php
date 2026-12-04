
<?php

require_once 'database.php';

$error = '';
$success = '';
$fullname = '';
$email = '';

if (isset($_POST['register'])) {

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($fullname === '' || $email === '' || $password === '' || $confirm_password === '') {
        $error = 'All fields are required.';

    } elseif (strlen($fullname) > 100) {
        $error = 'Full name is too long.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';

    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';

    } elseif (strlen($password) > 72) {
        $error = 'Password is too long.';

    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';

    } else {

        $stmt = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {

            $error = 'Email is already registered.';

        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $insert = $conn->prepare(
                "INSERT INTO users (fullname, email, password) VALUES (?, ?, ?)"
            );

            $insert->bind_param("sss", $fullname, $email, $hashed_password);

            try {
                if ($insert->execute()) {
                    $success = 'Account created successfully!';

                    $fullname = '';
                    $email = '';
                } else {
                    $error = 'Registration failed. Please try again.';
                }
            } catch (mysqli_sql_exception $e) {
                $error = 'Registration failed. Email may already be registered.';
            }

            $insert->close();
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
    <title>SNAP | Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <img src="logo.png" alt="SNAP Logo" class="logo">

    <div class="container">

        <h1>Create Account</h1>
        <p class="subtitle">Join SNAP and start sharing your moments!</p>

        <?php if ($error !== ''): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <?php if ($success !== ''): ?>
            <p class="success"><?php echo htmlspecialchars($success); ?></p>
        <?php endif; ?>

        <form action="register.php" method="POST" novalidate>

            <label for="fullname">Full Name</label>
            <input type="text" name="fullname" id="fullname"
                value="<?php echo htmlspecialchars($fullname); ?>"
                required>

            <label for="email">Email</label>
            <input type="email" name="email" id="email"
                value="<?php echo htmlspecialchars($email); ?>"
                required>

            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>

            <label for="confirm_password">Confirm your password</label>
            <input type="password" name="confirm_password"
                id="confirm_password" required>

            <button type="submit" name="register">Create Account</button>

        </form>

        <p class="navigation">
            Already have an account?
            <a href="welcome.php">Log In</a>
        </p>

    </div>

</body>
</html>

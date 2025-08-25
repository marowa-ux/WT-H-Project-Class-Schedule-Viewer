<?php
session_start();

if (isset($_SESSION['username'])){
    header("Location: welcome.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if (strlen($username) < 3) {
        $error = "Username must be at least 3 characters.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($password !== $password_confirm) {
        $error = "Passwords do not match.";
    } elseif (isset($users[$username])) {
        $error = "Username already exists.";
    } else {
   
        $users[$username] = password_hash($password, PASSWORD_DEFAULT);
        file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT));
        $success = "Registration successful! You can now <a href='login.php'>login</a>.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Class Schedule Viewer - Register</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <div class="container">
        <h1>Class Schedule Viewer</h1>
        <p class="description">Register a new account to access your class schedules.</p>

        <h2>Register</h2>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php elseif ($success): ?>
            <p class="success"><?= $success ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Username</label><br />
            <input type="text" name="username" required /><br />
            <label>Password</label><br />
            <input type="password" name="password" required /><br />
            <label>Confirm Password</label><br />
            <input type="password" name="password_confirm" required /><br /><br />
            <input type="submit" value="Register" />
        </form>

        <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
</body>
</html>

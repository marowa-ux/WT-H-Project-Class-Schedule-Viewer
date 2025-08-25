<?php
session_start();

$users = [
    'user1' => 'password123',
    'admin' => 'adminpass'
];

if (isset($_SESSION['username'])) {
    header("Location: welcome.php");
    exit();
} elseif (isset($_COOKIE['username'])) {
    $_SESSION['username'] = $_COOKIE['username'];
    header("Location: welcome.php");
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    if (isset($users[$username]) && $users[$username] === $password) {
        $_SESSION['username'] = $username;

        if ($remember) {
            setcookie('username', $username, time() + (7 * 24 * 60 * 60), "/");
        }

        header("Location: welcome.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>

<head>
    <title>Class Schedule Viewer - Login</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <div class="container">
        <h1>Class Schedule Viewer</h1>
        <p class="description">Login to access your personalized class schedules and manage your timetable efficiently.</p>
        
        <h2>Login</h2>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Username</label><br />
            <input type="text" name="username" required /><br />
            <label>Password</label><br />
            <input type="password" name="password" required /><br />
            <label>
                <input type="checkbox" name="remember" /> Remember me
            </label><br /><br />
            <input type="submit" value="Login" />
            
        </form>
        <p>Don't have an account? <a href="register.php">Register here</a></p>
    </div>
</body>
</html>

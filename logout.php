<?php
session_start();

// Clear session data
session_unset();
session_destroy();

// Clear cookie
setcookie('username', '', time() - 3600, "/");

header("Location: login.php");
exit();

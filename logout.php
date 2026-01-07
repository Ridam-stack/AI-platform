<?php
require_once 'config.php';

// Clear session
session_destroy();

// Clear cookie
setcookie('auth_token', '', time() - 3600, '/', '', false, true);

// Redirect to login with success message
session_start();
$_SESSION['success'] = 'You have been successfully logged out.';
header('Location: login.php');
exit();
?>

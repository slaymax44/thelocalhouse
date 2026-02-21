<?php
session_start();
require_once '../config.php';

// Destroy all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Redirect to login page
redirect('login.php');
?>

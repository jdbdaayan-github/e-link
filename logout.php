<?php
session_start();

session_destroy();
$_SESSION['user_id'] = null;
$_SESSION['name'] = null;
header('Location: login.php');
exit;

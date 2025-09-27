<?php
require_once __DIR__.'/includes/functions.php';
/**
 * Login process.
 */
if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];
}
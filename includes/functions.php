<?php
session_start();
require_once __DIR__.'/../config/db.php';

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

function login($email, $password)
{
    $sql = 'SELECT * FROM users WHERE email = ?';
    $stmt = DB::conn()->prepare($sql);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    if($user)
    {
        if(password_verify($password, $user['pass']))
        {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            return true;
        }
    }
    else
    {
        return false;
    }
}

function register($name, $email, $password)
{
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = 'INSERT INTO users(name, email, pass) VALUES(?, ?, ?)';
    $stmt = DB::conn()->prepare($sql);
    $stmt->bind_param('sss', $name, $email, $hash);
    if($stmt->execute())
    {
        return true;
    }
    else{
        return false;
    }
}
function getUserNameById($id)
{
    $sql = 'SELECT * FROM users WHERE id = ?';
    $stmt = DB::conn()->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    return $user;
}




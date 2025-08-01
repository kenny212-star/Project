<?php
session_start(); // session starts at the beginning of the script.

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    
    if ($username == 'millionaire' && $password == 2233456) { 
        if (isset($_POST['remember'])) {
            
            setcookie('username', $username, time() + (86400 * 30), "/");
        }
        
        // session variable to indicate user is logged in.
        $_SESSION['logged_in'] = true;

        echo 'Login successful'; // display if the credentials match.

    } else {
        echo 'Login failed'; // display if the credentials do not match.
    }
}
?>
<?php
// Start PHP session to keep track of count
session_start();

if (!isset($_SESSION['username_count'])) {
    $_SESSION['username_count'] = 0; // Initialize count
}

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $filename = "usernames.html"; // The file where usernames will be stored
    $content = htmlspecialchars($username) . "<br>\n"; // the content to be appended

    // username that is appended to the file
    file_put_contents($filename, $content, FILE_APPEND);

    // Incrementing the username count
    $_SESSION['username_count']++;

    // The output of the current count
    echo 'Current username count is: ' . $_SESSION['username_count'];
}
?>
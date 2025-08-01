<?php
require_once('common.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $personality = $_POST['personality'];
    $os = $_POST['os'];
    $seekingMinAge = $_POST['seeking_min_age'];
    $seekingMaxAge = $_POST['seeking_max_age'];

    $userData = "$name,$gender,$age,$personality,$os,$seekingMinAge,$seekingMaxAge\n";

    file_put_contents('singles.txt', $userData, FILE_APPEND);

    printHeader();
?>

<div id="main">
    <h1>Thank You!</h1>
    <p>Welcome to Nerdieluv, <?php echo $name; ?>!</p>
    <p>Now <a href="matches.php">log in to see your matches!</a></p>
</div>

<?php
    printFooter();
} else {
    header("Location: signup.php");
    exit();
}
?>

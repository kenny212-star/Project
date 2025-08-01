<?php require_once('common.php'); 
if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}?>


<!DOCTYPE html>
<html>
<head>
    <title>Nerdieluv</title>
    <link rel="stylesheet" type="text/css" href="nerdieluv.css" />
</head>
<body>
    <?php printHeader(); ?>

    <div id="main">
        <h1>Matches for <?php echo $_GET['name']; ?></h1>

        <!-- Matches form -->
        <form action="matches-submit.php" method="GET">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" maxlength="16" required />

            <br />

            <input type="submit" value="View My Matches" />
        </form>
    </div>

    <?php printFooter(); ?>
</body>
</html>

<?php
require_once('common.php');

// Read the name parameter from the query string
$name = $_GET['name'];

// Read the contents of the singles.txt file
$singlesData = file_get_contents('singles.txt');

// Split the contents into individual records
$singles = explode("\n", $singlesData);

// Array to store the matches
$matches = array();

// Iterate over each record and find the matches
foreach ($singles as $single) {
    // Split the record into individual fields
    $fields = explode(",", $single);

    // Extract the relevant fields
    $singleName = $fields[0];
    $gender = $fields[1];
    $age = $fields[2];
    $personalityType = $fields[3];
    $os = $fields[4];
    $minAge = $fields[5];
    $maxAge = $fields[6];

    // Check if the single is a match
    if ($singleName !== $name && $gender !== getOppositeGender($name) && $age >= $minAge && $age <= $maxAge && $os === getFavoriteOS($name) && hasCommonPersonalityType($personalityType, getPersonalityType($name))) {
        // Add the match to the array
        $matches[] = array(
            'name' => $singleName,
            'gender' => $gender,
            'age' => $age,
            'personalityType' => $personalityType,
            'os' => $os
        );
    }
}

// Display the matches
?>
<!DOCTYPE html>
<html>
<head>
    <title>Nerdieluv - Matches</title>
    <link rel="stylesheet" type="text/css" href="nerdieluv.css" />
</head>
<body>
    <?php printHeader(); ?>

    <div id="main">
        <h1>Matches for <?php echo $name; ?></h1>

        <?php
        if (count($matches) > 0) {
            foreach ($matches as $match) {
                $matchName = $match['name'];
                $matchGender = $match['gender'];
                $matchAge = $match['age'];
                $matchPersonalityType = $match['personalityType'];
                $matchOS = $match['os'];

                echo '<div class="match">';
                echo '<img src="user.jpeg" alt="" ' . $matchName . '" />';
                echo '<h2>' . $matchName . '</h2>';
                echo '<ul>';
                echo '<li>Gender: ' . $matchGender . '</li>';
                echo '<li>Age: ' . $matchAge . '</li>';
                echo '<li>Personality type: ' . $matchPersonalityType . '</li>';
                echo '<li>Favorite OS: ' . $matchOS . '</li>';
                echo '</ul>';
                echo '</div>';
            }
        } else {
            echo '<p>No matches found.</p>';
        }
        ?>
    </div>

    <?php printFooter(); ?>
</body>
</html>

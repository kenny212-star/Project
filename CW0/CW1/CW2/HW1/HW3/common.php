<?php


session_start();

function isLoggedIn()
{
    return isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
}

function printHeader() {
    echo '<div id="header">';
    echo '<img src="nerdieluv.jpeg" alt="Nerdieluv Logo" />';
    echo '<h2>where meek geeks meet</h2>';
    echo '</div>';
}

function printFooter() {
    echo '<div id="footer">';
    echo '<p>&copy; 2023 Nerdieluv</p>';
    echo '</div>';
}

function getOppositeGender($gender) {
    return ($gender === 'M') ? 'F' : 'M';
}

function getFavoriteOS($name) {
    return 'Windows';
}

function getPersonalityType($name) {
    return 'ISTJ';
}

function hasCommonPersonalityType($type1, $type2) {
    $type1Chars = str_split($type1);
    $type2Chars = str_split($type2);

    foreach ($type1Chars as $char1) {
        if (in_array($char1, $type2Chars)) {
            return true;
        }
    }

    return false;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Thanks, sucker!</title>
    <link rel="stylesheet" href="sucker.css">
    </head>
<body>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $section = $_POST["section"];
    $credit_card = $_POST["credit_card"];
    $card_type = $_POST["card_type"];

    
    if (empty($name) || empty($section) || empty($credit_card) || empty($card_type)) {
        echo "<h1>Sorry</h1>";
        echo "<p>You didn't fill out the form completely. <a href='buyagrade.html'>Try again?</a></p>";
    } else {

        $data_to_save = $name . ";" . $section . ";" . $credit_card . ";" . $card_type . "\n";
        file_put_contents("suckers.html", $data_to_save, FILE_APPEND);
        
       
        echo "<h1>Thanks, sucker!</h1>";
        echo "<p>Your information has been recorded.</p>";
        echo "<dl>";
        echo "<dt>Name</dt><dd>" . $name . "</dd>";
        echo "<dt>Section</dt><dd>" . $section . "</dd>";
        echo "<dt>Credit Card</dt><dd>" . $credit_card . " (" . $card_type . ")</dd>";
        echo "</dl>";
        echo "<p>Here are all the suckers who have submitted here:</p>";
        echo "<pre>" . file_get_contents("suckers.html") . "</pre>";
    }
}
?>
</body>
</html>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">

<head>
  <title>Form Data</title>
</head>
<body>

<h1>Raw Form Data</h1>
<pre>
<?php
   print_r($_POST);  // this prints the associative array for debugging
?>
</pre>

<!-- Extract each form item from posted data -->

<h1>Form input values</h1>
<p>Your Name: <?php print htmlspecialchars($_POST["visitor_name"]) ?></p>
<p>Password: <?php print htmlspecialchars($_POST["password"]) ?></p>
<p>License accepted: <?php print htmlspecialchars($_POST["licenseOK"]) ?></p>
<p>Account type: <?php print htmlspecialchars($_POST["account_type"]) ?></p>
<p>Options: <?php 
    if(isset($_POST["options"]) && is_array($_POST["options"])) {
        echo implode(', ', $_POST["options"]);
    }
?></p>
<p>Operating system: <?php print htmlspecialchars($_POST["system"]) ?></p>
<p>Remarks: <?php print htmlspecialchars($_POST["remarks"]) ?></p>

<!-- Run thru all elements of the array of posted data -->

<h1>All Form Data</h1>

<?php
    foreach($_POST as $key => $val)
    {
        if(is_array($val)) {
            echo "<p>" . htmlspecialchars($key) . " = " . implode(', ', $val) . "</p>";
        } else {
            echo "<p>" . htmlspecialchars($key) . " = " . htmlspecialchars($val) . "</p>";
        }
    }
?>
</body>
</html>

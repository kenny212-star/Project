<?php require_once('common.php'); ?>

<?php printHeader(); ?>

<div id="main">
    <h1>Create a New Account</h1>
    <img src="nerdluv.jpeg" alt="Nerdieluv logo">
    
    <form action="signup-submit.php" method="POST">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" maxlength="16" required><br>
        
        <label for="gender">Gender:</label>
        <input type="radio" id="female" name="gender" value="F" checked>
        <label for="female">Female</label>
        <input type="radio" id="male" name="gender" value="M">
        <label for="male">Male</label><br>
        
        <label for="age">Age:</label>
        <input type="text" id="age" name="age" maxlength="2" required><br>
        
        <label for="personality">Personality type:</label>
        <input type="text" id="personality" name="personality" maxlength="4" required>
        <a href="http://www.humanmetrics.com/cgi-win/JTypes2.asp" target="_blank">What's this?</a><br>
        
        <label for="os">Favorite OS:</label>
        <select id="os" name="os">
            <option value="Windows" selected>Windows</option>
            <option value="Mac OS X">Mac OS X</option>
            <option value="Linux">Linux</option>
        </select><br>
        
        <label for="seeking_age">Seeking age:</label>
        <input type="text" id="seeking_min_age" name="seeking_min_age" maxlength="2" placeholder="min" required>
        <input type="text" id="seeking_max_age" name="seeking_max_age" maxlength="2" placeholder="max" required><br>
        
        <input type="submit" value="Sign Up">
    </form>
</div>

<?php printFooter(); ?>

// LOGOUT 
<?php
session_start(); // Start the session

// Destroy the session to log the user out
session_destroy();

// Redirect to the login page
header("Location: http://localhost/crowdfunding/php/logfrm.php");
exit(); // Make sure to exit to prevent further code execution
?>
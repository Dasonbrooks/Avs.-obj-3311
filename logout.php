<?php
// Start the session so we can access session variables
session_start();

// This  logs the user out
session_unset(); // Remove all session variables
session_destroy(); // kill the session itself

// Go to login page after logout
header("Location: login.php");
exit();

?>

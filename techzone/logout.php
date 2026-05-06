<?php
session_start();

// clear all session data
session_unset();
session_destroy();

// redirect to home page
header("Location: index.php");
exit();
?>
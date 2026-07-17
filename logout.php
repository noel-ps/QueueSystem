<?php
session_start();

// Delete session
$_SESSION = [];

// Destroy session
session_destroy();

header("Location:index.php");
exit;

?>
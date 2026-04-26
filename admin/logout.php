<?php
// Path: admin/logout.php
session_start();

// Saary session variables khatam karein
$_SESSION = array();

// Session destroy karein
session_destroy();

// Redirect path: Admin folder se bahar nikal kar login.php par jana
header("Location: ../login.php");
exit();
?>
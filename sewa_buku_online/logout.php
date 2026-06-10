<?php
session_start();
session_destroy();
// Redirect ke landing page
header("Location: ../index.php");
exit;
?>
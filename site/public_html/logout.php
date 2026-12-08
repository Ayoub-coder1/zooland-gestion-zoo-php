<?php
require_once 'commun.php';

session_unset();
session_destroy();

header("Location: index.php");
exit;
?>

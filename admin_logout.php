<?php

session_start();
$_SESSION = [];
session_destroy();

header('Refresh:0;url=admin_login.php');
?>

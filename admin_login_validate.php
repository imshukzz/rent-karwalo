<?php
include 'connection.php';
session_start();

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$pp = $pdo->prepare("SELECT password FROM users WHERE username = ? AND type = 'admin'");
$pp->execute([$username]);
$hash = $pp->fetchColumn();

if ($hash !== false && password_verify($password, $hash))
{
	session_regenerate_id(true);
	$_SESSION['admin'] = $username;
	echo "SUCESSFULLY LOGGED IN";
	header("Refresh:0;url=admin.php");
}
else
{
   echo"INCORRECT";
   header('Refresh:0;url=admin_login.php');
}

?>

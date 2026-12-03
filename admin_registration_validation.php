<?php
include 'connection.php';
require_admin();

$username  = trim($_POST['user'] ?? '');
$password  = $_POST['passw'] ?? '';
$password1 = $_POST['passw1'] ?? '';

if ($username !== '' && $password !== '' && $password === $password1)
{
	$p = $pdo->prepare("INSERT INTO users (username, password, type) VALUES (?, ?, 'admin')");
	$p->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
	echo "REGISTRATION SUCESSFULL";
}
else
{
	echo "passwords dont match";
	header("REFRESH:1;url=admin_registration.php");
}

?>
<html>
</html>

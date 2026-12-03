<?php
include 'connection.php';
include 'design.php'; 
session_start();

$cuser = $_POST['username'] ?? '';
$cpass = $_POST['password'] ?? '';

$pp = $pdo->prepare("SELECT password FROM users WHERE username = ? AND type = 'customer'");
$pp->execute([$cuser]);
$hash = $pp->fetchColumn();

if ($hash !== false && password_verify($cpass, $hash))
{
	echo "ready";
	session_regenerate_id(true);
	$_SESSION['login'] = $cuser;

	if (!empty($_POST['book_order']))
		header('Refresh:1;url=book_order.php');
	else
		header('Refresh:0;url=homepage.php');
}
else
{
	echo "<div class='notification is-danger' align='center'>
  Wrong username or password try again</div>";
}

?>

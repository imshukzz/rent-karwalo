<?php
include 'connection.php';
include 'design.php';

$cusname  = trim($_POST['cname'] ?? '');
$cusemail = trim($_POST['cmail'] ?? '');
$cusno    = trim($_POST['ccno'] ?? '');
$cusadd   = trim($_POST['cadd'] ?? '');
$cuspass  = $_POST['cpass'] ?? '';

if ($cusname === '' || !filter_var($cusemail, FILTER_VALIDATE_EMAIL) || $cuspass === '')
{
	echo "Please fill all fields with valid details";
	header('Refresh:2;url=customer_registration.php');
	exit;
}

$p = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
$p->execute([$cusemail]);
if ($p->fetchColumn() < 1)
{
	$hash = password_hash($cuspass, PASSWORD_DEFAULT);

	$p = $pdo->prepare("INSERT INTO customer (cust_name, cust_contact, cust_email, cpassword, cust_add) VALUES (?, ?, ?, ?, ?)");
	$p->execute([$cusname, $cusno, $cusemail, $hash, $cusadd]);

	$u = $pdo->prepare("INSERT INTO users (username, password, type) VALUES (?, ?, 'customer')");
	$u->execute([$cusemail, $hash]);
	header('Refresh:0;url=homepage.php');
}
else
{
	echo "Email already exists";
	header('Refresh:1;url=homepage.php');
}

?>
<!DOCTYPE html>
<html>
</html>

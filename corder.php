<?php

include 'connection.php';
session_start();
if (empty($_SESSION['login'])) {
	http_response_code(403);
	exit;
}
$i=(int)($_POST['i'] ?? 0);
$pr=$pdo->prepare("Update booking set status='Cancelled' where book_id=? and cust_email=? and status='pending'");
$pr->execute([$i, $_SESSION['login']]);
?>
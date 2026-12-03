<?php
include 'connection.php';
include 'header.php';
include 'design.php';


$name=$_POST['name'] ?? '';
$email=$_POST['e-mail'] ?? '';
$msg=$_POST['mssg'] ?? '';



$p=$pdo->prepare("Insert into customer_queries (cust_name,cust_email,cust_msg) values (?, ?, ?)");
$p->execute([$name, $email, $msg]);



echo"Query Recorded! Yor query will be responded shortly via email you provided. You will be redirected to Contact Us page again!";
header('Refresh:5;url=contact_us.php')

?>
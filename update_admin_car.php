<?php 
//(name''brand''category''quantity''rate''detail'file')

include 'connection.php';
require_admin();
$name=trim($_POST['n'] ?? '');
$brand=trim($_POST['b'] ?? '');
$category=$_POST['c'] ?? '';
$quantity=(int)trim($_POST['q'] ?? '0');
$rate=(int)trim($_POST['r'] ?? '0');
$detail=trim($_POST['d'] ?? '');
$bid=(int)($_POST['i'] ?? 0);


$q=$pdo->prepare("update car set car_name=?, brand=?, category=?, quantity=?, rental_rate=?, details=? where car_id=?");
$q->execute([$name, $brand, $category, $quantity, $rate, $detail, $bid]);
header("Refresh:0;url=admin_add_car_details.php");

?>

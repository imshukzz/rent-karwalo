<?php 
$id=$_POST['data'];

session_start();


$key=array_search($id,$_SESSION['id']);
unset($_SESSION['id'][$key]);
$_SESSION['id']=array_values($_SESSION['id']);

unset($_SESSION['dob'][$key]);
$_SESSION['dob']=array_values($_SESSION['dob']);


unset($_SESSION['dor'][$key]);
$_SESSION['dor']=array_values($_SESSION['dor']);

header("Refresh:1;url=view_cart.php");



?>
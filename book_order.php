<?php 		
include 'connection.php';
include 'design.php'; 
include 'header.php';
session_start();

if(!empty($_SESSION['login']))
{

$userid=$_SESSION['login'];	$index=0;
foreach($_SESSION['id'] as $brow)
{
$index++;
$dor=$_SESSION['dor'][$index-1];

$dob=$_SESSION['dob'][$index-1];


$brow=(int)$brow;
$n=$pdo->prepare("select * from car where car_id=?");
$n->execute([$brow]);
$na=$n->fetch(PDO::FETCH_ASSOC);

$dor=$_SESSION['dor'][$index-1];

$dob=$_SESSION['dob'][$index-1];

$pd=$pdo->prepare("SELECT DATEDIFF(?, ?) AS diff");
$pd->execute([$dor, $dob]);
$time=$pd->fetch(PDO::FETCH_ASSOC);

$cost=$time['diff']*$na['rental_rate'];


$i=$pdo->prepare("Select * from customer where cust_email=?");
$i->execute([$userid]);
$id=$i->fetch(PDO::FETCH_ASSOC);
echo e($id['cust_id'] ?? '');


$inic=$cost*40/100;

$i=$pdo->prepare("INSERT INTO booking (car_id, cust_email, cost, inicost, d_o_r, d_o_b, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
$i->execute([$brow, $userid, $cost, $inic, $dor, $dob]);


}

?>

<?php }
else
{
?>
<div align="center">
<h1> Login or Register to confirm the booking. </h1>
<form action="customer_login.php" method="POST">
<input type="text" name="book_order" value="book_order" hidden>
                       <input class="button is-danger" type="submit" value="Login">


</form>
</div>

<?php } ?>

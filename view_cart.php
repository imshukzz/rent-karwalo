<?php 
include 'connection.php';
include 'design.php'; 
include 'header.php';

session_start();
$index=0;
//$dob1=$_POST['dob'];
//$dor2=$_POST['dor'];
if(!empty($_SESSION['id']))
{
?>


<body>
<?php
?>

<section class="section" align="center">
<div class="container">
<div class="heading">
<h1 class="title">YOUR CART</h1>
<h2 class="subtitle">

</h2>

<table class="table is-stripped" align="center"  border="1">
<tr><th>Name</th><th>Start Date</th> <th>End Date </th><th>No of days</th> <th> RATE</th><th>Actions</th> <th>Initial Payment</th><th>TOTAL </th></tr>
<?php


foreach($_SESSION['id'] as $brow)
{
$index++;
?>

<tr>
<?php
$n=$pdo->prepare("select * from car where car_id=?");
$n->execute([(int)$brow]);
$na=$n->fetch(PDO::FETCH_ASSOC);

$dor=$_SESSION['dor'][$index-1];

$dob=$_SESSION['dob'][$index-1];

$pd=$pdo->prepare("SELECT DATEDIFF(?, ?) AS diff");
$pd->execute([$dor, $dob]);
$time=$pd->fetch(PDO::FETCH_ASSOC);
//print_r($time);
?>

<td> <p><figure class="image is-96x96">
<img src=<?php echo $na['car_img'] ?>>
</figure> <b> <?php  echo $na['car_name'] ;?> </b> </p></td>
<td><b> <?php echo e($_SESSION['dob'][$index-1])  ?></b> </td>
<td><b> <?php echo e($_SESSION['dor'][$index-1])  ?></b></td>
<td><b> <?php echo $time['diff'] ?></b></td>
<td><b> <?php echo $na['rental_rate']."/day"; ?></b> </td>
<td><a id='<?php echo $brow ?>' onclick="rem(this)" ><button class="delete is-medium" style="background-color: red;" > </button></td>
<td><?php  $cost=$time['diff']*$na['rental_rate']; $ini=$cost*40/100; echo $ini; ?>
<td> <b><?php echo $cost;?>
 </b></td>
</tr> 
<?php }?>			
</table>
</div>
</div>
</section>
<?php 
if(isset($_SESSION['login']) && !empty($_SESSION['login']))
{
?>
<div align="center">
<input type="button" value="CONFIRM" class="button is-danger" onclick="properbook()" >
</div>
<?php 
}
else {
?>
<div align="center">
<input type="button" value="CONFIRM" class="button is-danger" onclick="book()" >
</div>
<?php }
?>

</body>


<script type="text/javascript">
function rem(evt)
{
var i=evt.id;
console.log(i);
console.log(evt);
$("#"+i).closest("tr").remove();

$.post('remove_cart.php',{data:i},function(data){

});

}

function book()
{
window.location.href="book_order.php";
}

function properbook()
{
$.post('book_order.php',{data:'c'},function(data){

alert("BOOKING CONFIRMED");

window.location.href="homepage.php";


});
}
</script>




<?php


$n=$pdo->prepare("select * from car where car_id=?");
$n->execute([(int)$brow]);
$na=$n->fetch(PDO::FETCH_ASSOC);

$qua = $na['quantity'];
$rate = $na['rental_rate'];


}

else
{
echo "<body>  <div class='notification is-danger' align='center'>
<b>No items have been added to the cart. 
</b></div></body>"
?>



<?php }  ?>


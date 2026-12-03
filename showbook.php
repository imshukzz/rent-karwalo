<?php
include 'connection.php';
include 'design.php';
include 'login_header.php';

session_start();

$userid=$_SESSION['login'] ?? '';


if(!empty($_SESSION['login']))
{
	
	$exe=$pdo->prepare("select * from booking where cust_email=?");
	$exe->execute([$userid]);
	$pf=$exe->fetchall();



 } ?> 



	 
		

		
 
<html>
 <body>
 
  
 <?php if(!empty($pf))
 { 
 	?>
  <div class="column">
<p class="notification is-success" align="center" > <font size="6"> Edit/View Your Bookings here </font></p>
</div>
<table class="table is-striped"   border="1">
<thead>
<tr> <th>Booking Id</th> <th> Car Id</th> <th> Customer email</th>  <th>  Total Amount </th> <th>Initial Amount</th> <th> Date of booking </th> <th> Date of return </th> <th> Status</th> <th>CANCEL ORDER</th> </tr>
</thead>
<?php 

	foreach($pf as $key){
	
	?>
	<tr><td><?php echo $key['book_id'] ?> </td> 
	<td><?php echo $key['car_id'] ?> </td> 
	<td><?php echo e($key['cust_email']) ?> </td> 
	<td><?php echo $key['cost'] ?> </td>
  <td><?php echo $key['inicost']; ?> </td>
	<td><?php  echo $key['d_o_b'] ?> </td>
	<td><?php echo $key['d_o_r']; ?> </td>

	<td><?php echo $key['status']; ?> </td>
  <td> <?php  if ($key['status']=="pending") { ?><input type="button" value="Cancel" onclick="can('<?php echo $key['book_id']; ?>')"> <?php } ?></td>
	
	</tr> 
	<?php } ?>
</table> <?php } else { ?>



  <div class='notification is-danger'> YOU HAVE NOT BOOKED ANY CAR YET </div> <?php }?>
	 
		
		



 </body>
 <script type="text/javascript">
   function can(bid)
   {
$.post('corder.php',{i:bid},function(data){
alert("Cancelled Note:Initial Amount is not Refundable");
});
window.location.reload();
   }
 </script>
</html>


		
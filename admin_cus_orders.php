<?php
include 'connection.php';
require_admin();
include 'design.php'; 
include 'admin_head.php';
 

						$q="select * from booking where status = 'pending'";
						
						$p=$pdo->prepare($q);
						$p->execute();
						$viewall=$p->fetchall();
						$c=count($viewall);

?>
<html>

	<body>
	

  <div class="column">
    <p class="notification is-info" align="left" > <font size="6"> Customer Booking details </font></p>
  </div>
  			
  					<!-- Start Date:<input type="date" name="start" onchange="fun1(this)" > &nbsp&nbsp&nbsp
  					End Date:<input type="date" name="end" onchange="fun1(this)"> --> 
  					<div align="right">
  					Sort:<select name="sort" onchange="sort(this)">
  					<option >  </option>
  					<option value="All"> All Bookings </option>
  					<option value="pending" >Pending</option>
  					<option value="Completed">Completed</option>
  					<option value="Cancelled">Cancelled</option>
  					</select> &nbsp&nbsp
                       
                       <input type="text" placeholder="Search" align="right" id="search" onkeyup="fun1(this)"  >
                       </div>
					

  					
  					<div id="ajax">

  					 

					<table class="table is-striped"   border="1">
<thead>
<tr> <th>Booking Id</th> <th> Car Id</th> <th> Customer email</th>  <th>  Total Amount </th><th>Initial Amount</th> <th> Date of booking </th> <th> Date of return </th> <th> Status</th> </tr>
</thead>

<tfoot>
<tr> <th>Booking Id</th> <th> Car Id</th> <th> Customer email</th>  <th>  Total Amount </th><th>Initial Amount</th> <th> Date of booking </th> <th> Date of return </th> <th> Status</th> </tr>
</tfoot>
	<?php 

	foreach($viewall as $key){
	
	?>
	<tr><td><?php echo $key['book_id'] ?> </td> 
	<td><?php echo $key['car_id'] ?> </td> 
	<td><?php echo e($key['cust_email']) ?> </td> 
	<td><?php echo $key['cost'] ?> </td>
	<td><?php echo $key['inicost'] ?> </td>
	<td><?php  echo $key['d_o_b'] ?> </td>
	<td><?php echo $key['d_o_r']; ?> </td>

	<td> 
	
		<button   name="cb1" onclick="upd(<?php echo $key['book_id'] ?>)">Completed</button> <br> 
 	

	</td>
	
	</tr> <?php } ?>
			</table>
	</div>

	</body>
	<script type="text/javascript">
	
	function sort(thi)
	{
		b=thi.value
	
		$.post('show_records.php',{sort1:b},function(data){
			$("#ajax").empty();
			$("#ajax").append(data);
		
		}
			)

	}
	function fun1(thi)
	{
		a=thi.value
	
		$.post('search_records.php',{val:a},function(data){
			$("#ajax").empty();
			$("#ajax").append(data);
		
		}
			)

	}

	function upd(a){
		$.post('update_order.php',{id:a},function(data){
			alert("THE BOOKING ID ="+a+" is Completed");
			window.location.reload();
		});
	}

	</script>
</html>	
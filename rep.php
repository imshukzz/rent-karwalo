<?php 
include 'connection.php';
require_admin();
$total=0;
$itotal=0;
$a = $_POST['val'] ?? '';


								if($a=="")
{
$exe=$pdo->prepare("Select * from booking");
$exe->execute();
}
else
{
$exe=$pdo->prepare("Select * from booking where status='Completed' and d_o_b=?");
$exe->execute([$a]);
}
								$fe=$exe->fetchAll();

$str="";

$str .= "<table class='table is-striped'   border='1'>
<thead>
<tr> <th>Booking Id</th> <th> Car Id</th> <th> Customer email</th>  <th>  Total Amount </th><th>Initial Amount</th> <th> Date of booking </th> <th> Date of return </th> <th> Status</th> </tr>
</thead>
<tfoot>
<tr> <th>Booking Id</th> <th> Car Id</th> <th> Customer email</th>  <th>  Total Amount </th> <th>Initial Amount</th><th> Date of booking </th> <th> Date of return </th> <th> Status</th> </tr>
</tfoot>";
	 

	foreach($fe as $key){
	$total=($key['cost'])+$total;
	
	$str .= "<tr><td>".$key['book_id']." </td> 
	<td>". $key['car_id'] ." </td> 
	<td>".e($key['cust_email']) ." </td> 
	<td>". $key['cost'] ." </td>
	<td>".$key['inicost']."</td>
	<td>".$key['d_o_b'] ." </td>
	<td>".$key['d_o_r'] ." </td>

	<td> " . $key['status'] ." <br> </td>
	
	</tr>"; }$str.="</table> <br>

	<b>TOTAL COLLECTION : Rs.".$total."</b> "  ;

echo $str;
?>
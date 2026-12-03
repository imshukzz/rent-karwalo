<?php 
include 'connection.php';
require_admin();
$s=$_POST['sort1'] ?? '';
?>

<html>
<script type="text/javascript">
function sort2(thi)
	{
		b=thi.value
	
		$.post('show_records.php',{sort2:b},function(data){
			$("#ajax").empty();
			$("#ajax").append(data);
		
		}
			)

	}   </script>
<body>
<?php
// $so=$_POST['sort2'];

if($s=="all")
{
	$q="Select * from booking  ";

$exe=$pdo->prepare($q);
$exe->execute();
$fe=$exe->fetchAll();
$count=count($fe);
$str="";

$str .= " <b>Pending Bookings are :-".  $count ." </b>  		<table class='table is-striped'   border='1'>
<thead>
<tr> <th>Booking Id</th> <th> Car Id</th> <th> Customer email</th>  <th>  Total Amount </th><th>Initial Amount</th> <th> Date of booking </th> <th> Date of return </th> <th> Status</th> </tr>
</thead>
<tfoot>
<tr> <th>Booking Id</th> <th> Car Id</th> <th> Customer email</th>  <th>  Total Amount </th><th>Initial Amount</th> <th> Date of booking </th> <th> Date of return </th> <th> Status</th> </tr>
</tfoot>";


foreach($fe as $key){


$str .= "<tr><td>".$key['book_id']." </td> 
<td>". $key['car_id'] ." </td> 
<td>".e($key['cust_email']) ." </td> 
<td>". $key['cost'] ." </td>
<td>".$key['inicost']."</td>
<td>".$key['d_o_b'] ." </td>
<td>".$key['d_o_r'] ." </td>

<td> 

<button   name='cb1' onclick='upd(" . $key['book_id'] .")''>Completed</button> <br> 


</td>

</tr>"; }$str.="</table>";

echo $str;
}


if($s=="pending")
{
$q="Select * from booking where status='pending'  ORDER BY d_o_b ASC ";

$exe=$pdo->prepare($q);
$exe->execute();
$fe=$exe->fetchAll();
$count=count($fe);
$str="";

$str .= " <b>Pending Bookings are :-".  $count ." </b>  </div> 	
  					<table class='table is-striped'   border='1'>
<thead>
<tr> <th>Booking Id</th> <th> Car Id</th> <th> Customer email</th>  <th>  Total Amount </th><th>Initial Amount</th> <th> Date of booking </th> <th> Date of return </th> <th> Status</th> </tr>
</thead>
<tfoot>
<tr> <th>Booking Id</th> <th> Car Id</th> <th> Customer email</th>  <th>  Total Amount </th><th>Initial Amount</th> <th> Date of booking </th> <th> Date of return </th> <th> Status</th> </tr>
</tfoot>";


foreach($fe as $key){


$str .= "<tr><td>".$key['book_id']." </td> 
<td>". $key['car_id'] ." </td> 
<td>".e($key['cust_email']) ." </td> 
<td>". $key['cost'] ." </td>
<td>".$key['inicost']."</td>
<td>".$key['d_o_b'] ." </td>
<td>".$key['d_o_r'] ." </td>

<td> 

<button   name='cb1' onclick='upd(" . $key['book_id'] .")''>Completed</button> <br> 


</td>

</tr>"; }$str.="</table>";

echo $str;
}

elseif($s=="Cancelled")
{
	$total=0;
$q="Select * from booking where status='Cancelled' ORDER BY d_o_b ASC ";
$exe=$pdo->prepare($q);
$exe->execute();
$fe=$exe->fetchAll();
$count=count($fe);
$str="";


$str .= " <b>Pending Bookings are :-".  $count ." </b> 	<table class='table is-striped'   border='1'>
<thead>
<tr> <th>Booking Id</th> <th> Car Id</th> <th> Customer email</th>  <th>  Total Amount </th><th>Initial Amount</th> <th> Date of booking </th> <th> Date of return </th> <th> Status</th> </tr>
</thead>
<tfoot>
<tr> <th>Booking Id</th> <th> Car Id</th> <th> Customer email</th>  <th>  Total Amount </th> <th>Initial Amount</th><th> Date of booking </th> <th> Date of return </th> <th> Status</th> </tr>
</tfoot>";


foreach($fe as $key){

$total=$key['inicost']+$total;
$str .= "<tr><td>".$key['book_id']." </td> 
<td>". $key['car_id'] ." </td> 
<td>".e($key['cust_email']) ." </td> 
<td>". $key['cost'] ." </td>
<td>".$key['inicost']."</td>
<td>".$key['d_o_b'] ." </td>
<td>".$key['d_o_r'] ." </td>

<td> 

<button   name='cb1' onclick='upd(" . $key['book_id'] .")''>Completed</button> <br> 


</td>

</tr>"; }$str.="</table> <br> <b>Initial Amount collected: Rs".$total."</b>";

echo $str;


}
elseif($s=="Completed")
{
$total=0;	
$q="Select * from booking where status='Completed' ORDER BY d_o_b ASC";
$exe=$pdo->prepare($q);
$exe->execute();
$fe=$exe->fetchAll();
$count=count($fe);
$str="";


$str .= " <b>Pending Bookings are :-".  $count ." </b> 
			<div align='right'>
  					
	<table class='table is-striped'   border='1'>
<thead>
<tr> <th>Booking Id</th> <th> Car Id</th> <th> Customer email</th>  <th>  Total Amount </th><th>Initial Amount</th> <th> Date of booking </th> <th> Date of return </th> <th> Status</th> </tr>
</thead>
<tfoot>
<tr> <th>Booking Id</th> <th> Car Id</th> <th> Customer email</th>  <th>  Total Amount </th><th>Initial Amount</th> <th> Date of booking </th> <th> Date of return </th> <th> Status</th> </tr>
</tfoot>";


foreach($fe as $key){

$total=$key['cost']+$total;
$str .= "<tr><td>".$key['book_id']." </td> 
<td>". $key['car_id'] ." </td> 
<td>".e($key['cust_email']) ." </td> 
<td>". $key['cost'] ." </td>
<td>".$key['inicost']."</td>
<td>".$key['d_o_b'] ." </td>
<td>".$key['d_o_r'] ." </td>
<td> 

<button   name='cb1' onclick='upd(" . $key['book_id'] .")''>Completed</button> <br> 

</td>

</tr>"; }$str.="</table> 
 
<br> <b>Total Collection Details:Rs ".$total." </b>";
echo $str;
}
					
?>
<?php
include 'connection.php';
require_admin();
include 'design.php'; 
include 'admin_head.php';

$query="SELECT * FROM car ORDER BY car_id ASC";
$view=$pdo->prepare($query);
$view->execute();
$viewall=$view->fetchall();

?>




<html>
	<script type="text/javascript">
		//edit function.

		function enable(a)
		{	

			if(document.getElementById('name'+a).disabled)
			{
			document.getElementById('name'+a).disabled = false;
			document.getElementById('brand'+a).disabled = false;
			document.getElementById('category'+a).disabled = false;
			document.getElementById('quantity'+a).disabled = false;
			document.getElementById('rate'+a).disabled = false;
			document.getElementById('detail'+a).disabled = false;
			document.getElementById('file'+a).disabled = false;
		    }
		    else
		    {
		    	document.getElementById('name'+a).disabled = true;
		    	document.getElementById('brand'+a).disabled = true;
				document.getElementById('category'+a).disabled = true;
				document.getElementById('quantity'+a).disabled = true;
				document.getElementById('rate'+a).disabled = true;
				document.getElementById('detail'+a).disabled = true;
				document.getElementById('file'+a).disabled = true;
		    
		    }
		}
	</script>
<body>

    <!-Car update codes->

<div>

<form method="POST" action="update_bike.php">


  <div class="column">
    <p class="notification is-light" align="left" > <font size="6"> Update Car's </font></p>
  </div>
   
<table class="table is-striped" align="center"  border="1">
<thead>
<tr> <th>Car Id</th> <th> Car Name</th> <th> Car Brand</th>  <th>  Category </th> <th> Quantity </th> <th> Rental Rate </th> <th> Details</th><th> Image </th><th> Delete Record </th> <th>Update Record </th> </tr>
</thead>

<tfoot>
<tr> <th>Car Id</th> <th> Car Name</th> <th> Car Brand</th>  <th>  Category </th> <th> Quantity </th> <th> Rental Rate </th> <th> Details</th><th> Image </th><th> Delete Record </th> <th>Update Record </th> </tr>
</tfoot>

<?php
$index=0;
foreach($viewall as $key){
$bid=$key['car_id'];                                                                  
?>
<tr>
<td>   <a class="button is-info" onclick='enable("<?php echo $index?>");'>Edit Car Id: <?php echo $key['car_id'] ?> </a></td>

<td> <input type="text" id="<?php echo 'name'.$index ?>" name="name" value="<?php echo $key['car_name'] ?>"  size="14"  disabled required>  </td>

<td> <input type="text" id="<?php echo 'brand'.$index ?>" name="brand" value="<?php echo $key['brand'] ?>"  size="7"  disabled required>  </td>

<td> <select id="<?php echo 'category'.$index ?>" name="category" disabled>
    <option value="<?php echo $key['category'] ?>"><?php echo $key['category'] ?></option>
    <option value="Hatchback">Hatchback</option>
    <option value="Sedan">Sedan</option>
    <option value="SUV">SUV</option> 
	</select>   </td>

<td> <input type="text" id="<?php echo 'quantity'.$index ?>" name="quantity" value="<?php echo $key['quantity'] ?>"  size="1"  disabled required>  </td>

<td> Rs.<input type="text" id="<?php echo 'rate'.$index ?>" name="rate" value=" <?php echo $key['rental_rate'] ?>"  size="4"  disabled required>/Day  </td>

<td> <textarea  id="<?php echo 'detail'.$index ?>" name="detail" disabled required> <?php echo $key['details'] ?>  </textarea>   </td>

<td><figure class="image is-96x96"> <img src="<?php echo $key['car_img'] ?>" > </figure> <input type="file" id="<?php echo 'file'.$index ?>" name="file" disabled>   </td>

<td><a href="javascript:void(0)" class="delete is-medium" onclick='rem("<?php echo $bid ?>")' style="background-color: red;" > <span><i class="fa-window-close"></i></span></a>


</td>
 
<td> <input type="button" id="<?php echo ':'.$index ?>" onclick='update("<?php echo $index ?>","<?php echo $bid ?>")' value="Update" > </td>


</tr>
 <?php 
 $index++;
 }
 ?>
</table>

		   <input type="button" onclick="window.location.reload()" value="REFRESH">
</form>	
</div>





<!-This is car update code->




<div>


	<form method="POST" enctype="multipart/form-data"  action="add_car_val.php">
 </div>
  <div class="column">
    <p class="notification is-info" align="left" > <font size="6">Add Car's</font></p>
  </div>
  

<table class="table is-striped" align="center"  border="1">


<tr><th>Enter Car Name</th><th>Enter Car Brand</th> <th> Select Category </th><th>Enter Quantity </th> <th>Enter Rental Rate </th> <th> Enter Details </th> <th>Upload Image </th></tr>
	

	<td>	<input type="text" name="carname" required=""> </td>
	
	<td>	<input type="text" name="carbrand" required=""></td>
	
	<td>	<select name="category" required="">
    <option value="">Select...</option>
    <option value="Hatchback">Hatchback</option>
    <option value="Sedan">Sedan</option>
    <option value="SUV">SUV</option>
     
	</select> </td> 
	<td>	<input type="number" name="quantity" min="1" max="100" required=""> </td>
    
	<td>    <input type="number" name="rate"  min="100"  required="">  </td>

	<td>	<textarea name="details" > </textarea> </td>

	<td>	<input type="file" name="carimg" required="" title="Please Select a Image"> </td>
 
</table>
	<input type="submit" value="ADD CAR" align="center">


</form>

</div>

<script type="text/javascript">function update(a,i)
{

if(document.getElementById('name'+a).disabled)
			{
			alert("Enable editing");
			}
			else
			{
			
			var n=document.getElementById('name'+a).value ;
			var b=document.getElementById('brand'+a).value ;
			var c=document.getElementById('category'+a).value;
			var q=document.getElementById('quantity'+a).value;
			var r=document.getElementById('rate'+a).value;
			var d=document.getElementById('detail'+a).value;
		//	var f=document.getElementById('file'+a).value;
		    $.post('update_admin_car.php',{n:n,b:b,c:c,q:q,r:r,d:d,i:i},function(data){
		    	alert("Updated");
		    });

			}

	}


	</script>
<script type="text/javascript">
	
	function rem(i)
{

if(!confirm("Delete car id "+i+"?"))
return;
$.post('remove_admin.php',{i:i},function(data){
alert($.trim(data)=="ok" ? "Removed" : "Could not remove car");
window.location.reload();
});
}

</script>
</body>

</html>
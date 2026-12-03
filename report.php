<?php
include 'connection.php';
require_admin();
include 'admin_head.php';



?>
<html>
<head>

</head>
<body>
		<div align="center">
		<input type="text" placeholder="Search" align="right" id="search" onkeyup="fun1(this)"  >
		</div>
		 <div class="column">
    <p class="notification is-success" align="center" > <font size="6"> View per day record here</font></p>
  </div>
		<div id="ajax">




		</div>

</body>
<script type="text/javascript">
		function fun1(thi)
	{
		a=thi.value
	
		$.post('rep.php',{val:a},function(data){
			$("#ajax").empty();
			$("#ajax").append(data);
		
		}
			)

	}
</script>
</html>
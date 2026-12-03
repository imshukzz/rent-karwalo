<?php
include 'connection.php';
require_admin();
include 'header.php';

?>
<html>
<script type="text/javascript" >
function valpass()
{
var pass1 = $("#cpass").val();
var pass2 = $("#cpass1").val();
if(pass1!=pass2)
{
$("#passw").html("Passwords dont match");
$("#but").css("display","none");
} 
else
{


$("#passw").html("");
$("#but").css("display","block");
}
}


</script>
<body>



  <form method=post action="admin_registration_validation.php">

<div class="tile is-parent">
        <article class="tile is-child notification is-light">
            <p class="title">REGISTER AN ADMIN</p>
            <p class="subtitle"></p>


 ENTER USERNAME:<p class="control has-icon">
  					<input class="input" type="text" name="user" required="" >	
  					<span class="icon is-small">
    				<i class="fa fa-envelope"></i>
  					</span>
					</p>

 
  

 ENTER PASSWORD:	<p class="control has-icon">
					 <input class="input" id="cpass" type="password" name="passw" required="" onkeyup="valpass();" >  					

   					<span class="icon is-small">
    				<i class="fa fa-lock"></i>
  					</span>
					</p>
					

 RETYPE PASSWORD: <p class="control has-icon">
					 <input class="input" id="cpass1" type="password" name="passw1" required="" onkeyup="valpass();">  					

   					<span class="icon is-small">
    				<i class="fa fa-lock"></i>
  					</span>
					</p>
					<label id="passw" > </label>
  
  <input type="submit"  id="but" value="REGISTER ME">
   
   </article>
   </div>
  </form> 


</html>
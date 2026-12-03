

<?php
include 'connection.php';

include 'header.php';

$check="select * from customer ";
$c=$pdo->prepare($check);
$c->execute();
$f=$c->fetchall();






?>
<html>
<head>
<script type="text/javascript" >
function valpass()
{
var pass1 = $("#cpass").val();
var pass2 = $("#cpass1").val();
if(pass1!=pass2)
{
$("#passw").html("Passwords dont match");
$("#subb").css("display","none");
} 
else
{


$("#passw").html("");
$("#subb").css("display","block");
}
}


</script>

</head>
<div align="center">
<body>

<div class="tile is-3">
<form method="POST" id="lform" action="customer_registration_validation.php" name="registration">
	
	 <article class="tile is-child notification is-light">
    
            <p class="title">SIGN-UP</p>
            <p class="subtitle"></p>



<label class="label">Enter Name:</label>
<p class="control has-icon">

<input class="input" type="text" name="cname" id="cname"  pattern="[A-Z\sa-z]+" minlength="2" title="Please enter proper name" required >
<span class="icon is-small"><i class="fa fa-user-circle" aria-hidden="true"></i> </span>
</p>


<label class="label">Enter Email-id:</label>
<p class="control has-icon">
<input class="input" type="text" name="cmail" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}"  title="Please enter proper email id" required>
<span class="icon is-small">
<i class="fa fa-envelope"></i>
</span>
</p>


<label class="label">Enter Contact no:</label>
<p class="control has-icon">
<input class="input" type="text" id="ccno" name="ccno" pattern="[0-9]{10}" title="Please enter proper contact number" required>
<span class="icon is-small"> <i class="fa fa-address-book" aria-hidden="true"></i> </span>
</p>


<label class="label">Enter Address:</label>
<p class="control has-icon">
<input class="input"  type="text" name="cadd"  size="100" required>


<span class="icon">
<i class="fa fa-home"></i>
</span>

</p>


<label class="label">Enter password:</label>
<p class="control has-icon">
<input class="input" type="password" id="cpass" name="cpass"  onkeyup="valpass();" required pattern="[0-9]{8,10}" >
<span class="icon is-small">
<i class="fa fa-lock"></i>
</span>
</p>

<label class="label">Confirm password:</label>
<p class="control has-icon">
<input class="input" type="password" id="cpass1" name="cpass1" onkeyup="valpass();" required>
<span class="icon is-small">
<i class="fa fa-lock"></i>
</span>
</p>
<label id="passw" > </label>
<div align="center">

<input type="submit" id="subb" > </div>
</article>


</form>
</div>

</body>
</div>

</html>
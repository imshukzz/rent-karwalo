<?php
session_start();
if(isset($_SESSION['login']))
{
	session_destroy();
	header("Refresh:0;url=homepage.php");
}




?>
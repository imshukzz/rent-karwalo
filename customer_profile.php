<?php
include 'connection.php';
include 'design.php';
include 'login_header.php';
session_start();

$userid=$_SESSION['login'] ?? '';

$r=$pdo->prepare("select * from customer where cust_email=?");
$r->execute([$userid]);
$pfa=$r->fetchall();
  foreach ($pfa as $key)
  {

?>
<!DOCTYPE html>
<html>
<head>
	
</head>
<body>


<h1 class="title is-1" >Welcome <?php echo e($key['cust_name']); } ?> </h1>
       

       <a href="showbook.php"> <div class="card" >
  <div class="card-content">
    <p class="title">
      SHOW MY BOOKINGS.
    </p>
   
  </div>
</div>
</a>


       <a href="homepage.php"> <div class="card">
  <div class="card-content">
    <p class="title">
      BOOK A CAR      
    </p>
   
  </div>
</div>
</a>




</body>
</html>
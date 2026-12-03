<?php
include 'connection.php';
include 'header.php';
include 'design.php';

?>

<!DOCTYPE html>
<html>
<head>
	<title>Contact Us</title>
</head>
<body>


<section class="hero">
  <div class="hero-body">
    <div class="container">
      <h1 class="title">
        Contact Us!
      </h1>
      <h2 class="subtitle">
        Fill up the below form to contact us
      </h2>
    </div>
  </div>
</section>

<div align="center">

<form action="contact_final.php" method="POST">
<div class="tile is-5">
<article class="tile is-child notification is-light">
	<h1>Contact Form</h1> <br>
	<input class="input" type="text" name="name" placeholder="Your Name"> <br><br><br>
	<input class="input" type="email" name="e-mail" placeholder="Your Email"> <br><br><br>
	<textarea class="textarea" name="mssg" placeholder="Enter your query here!"></textarea> </br><br><br>
	<input type='Submit' value="SUBMIT" >
</article>
</div>
</form>

</div>


<section class="hero">
  <div class="hero-body">
    <div class="container">
      <h1 class="title">
        Drop us an Email!
      </h1>
      <h2 class="subtitle">
        Send us your queries via email @ contact@example.com
      </h2>
    </div>
  </div>
</section>



<section class="hero">
  <div class="hero-body">
    <div class="container">
      <h1 class="title">
        Call us
      </h1>
      <h2 class="subtitle">
        For any assistance call us at +91-90000-00000 (24/7 service) 
      </h2>
    </div>
  </div>
</section>

<?php 
include 'footer_cust.php';
?>

</body>
</html>
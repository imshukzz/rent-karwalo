<html>
<head>
<title> Welcome to Rent Karwalo </title>

<!-- Latest compiled and minified CSS -->

</head>
<body>


<?php
include 'header.php';
include 'connection.php';
include 'design.php';

$product_key = "SELECT * FROM car ORDER BY car_id ASC";
$p=$pdo->prepare($product_key);
$p->execute();
$pf=$p->fetchall();
$index=0;
?> 
<section class="hero is-light">
  <div class="hero-body">
    <div class="container">
      <h1 class="title">
        Welcome to RENT KARWALO
      </h1>
      <h2 class="subtitle">
        Select the available cars below to rent!
      </h2>
    </div>
  </div>
</section> 

<!-- codes from stackoverflow-->
            
<div id="div1">
<div class="box" style="margin:0 auto; width:90%">


<?php foreach($pf as $key) { 
  
  $bid=$key['car_id'];

  if($index%4==0)
  
  echo "<div class='columns' >";
  
  $index++;
?>


  <div class="column is-3">
  <div class="card" >
  <div class="card-image" >
    <figure class="image is-4by3">'
      <img src="<?php echo  $key["car_img"]; ?>" href="getDetails.php?bid=<?php echo $key['car_id'] ?>" height ="200" width="250"   onclick="book('<?php echo $key['car_id'] ?>')" >
    </figure>
  </div>
 '' <div class="card-content">
    <div class="media">
      
      <div class="media-content">
        <p class="title is-3"><b><?php echo $key["car_name"]; ?></b></p>
        <p class="subtitle is-4"><b>  <?php echo $key["rental_rate"]; ?>/Day</b></p>
      </div>
    </div>

    
  </div>
</div>
  </div>
  <?php 
  if($index%4==0&& $index!=0)
  
  echo "</div>";
?>

<?php }  ?>
</div>
</div>

</body>


  <script type="text/javascript" src="jquery.js"></script>


  <script type="text/javascript">
  function book(bid)
  {
   window.location.href= "gcar_details.php?bid="+bid;
  }
  
	function addc(a)
  {


$.post('addCart.php',{data:a},function(data){
alert("Successfully added to cart.");
alert(data);
});

}

  </script>

  <footer class="footer">
  <div class="content has-text-centered">
    <p>
      <strong>RENT KARWALO</strong> by Sharifa Tungekar, Shalu Singh and Shubhanshu Shukla 
  </br> </br>
  </div>
</footer>
</html>




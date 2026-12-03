<html>
<?php
include 'header.php';
include 'connection.php';


$id=(int)($_GET['bid'] ?? 0);



$q=$pdo->prepare("SELECT * FROM car where car_id=?");
$q->execute([$id]);
$key=$q->fetch(PDO::FETCH_ASSOC);

$qua=$key['quantity'];
$bid=$key['car_id'];
$brr=$key['rental_rate'];
$des=$key['details'];

$_SESSION['id']=$bid;
?>

 <form method="POST" action="view_cart.php">

<div class="tile is-ancestor">
      <div class="tile is-parent">
        <article class="tile is-child box">
          <p class="title"> <b> <?php echo $key["car_name"];   ?> </b></p>
          <p class="subtitle"> </p>   
             <figure class="tile is -4">     
             <img src="<?php  echo $key['car_img']; ?>"  >
       </figure >       
  

        </article>
      </div>
    
       <div class="tile is-parent">
      <article class="tile is-child box">
     
        <p class="title" style="outline-width: 5px"><b> <?php echo $key["car_name"];  ?>  </b></p>
       
         <span> Date of Booking:  <input type="date" id="dob" name="dob"  required="" >  </span> <br><br> 


         <span> Date of Return:&nbsp&nbsp&nbsp  <input type="date" id="dor" name="dor" required=""  > </span>
         
         

         <br><br><br>


         <p  >  <input type="button" value="ADD TO CART" onclick="addc('<?php echo $bid ?>')"> </p>
        
      </article>
    </div>
  </div>

<div class="tabs">
  <ul>
    <li  ><a id="1">DESCRIPTION</a></li>

    
    <li><a id="2">TERMS & CONDITIONS.</a></li>


    </ul>

</div>


</form>
                  <div class="media-content" id="t1" style="visibility: hidden;">
    <div class="content">
      <p>
       
      <b> <?php echo $des  ?> </b>
      </p>
    </div>  </div>              
               <div class="media-content" id="t2" style="visibility: hidden;">          
                    <div class="content">
      <p>
- Balance amount  will be charged at the time of handover.</br>
<b>- 40% of Total Amount as Booking fee will be charged right away.</b></br>
<b>- Booking Amount/Initial Amount is non refundable. </b>
<b>- Fuel charges are not included.</b></br>
- A security amount of Rs.5000 may be charged.</br>
      </p>
    </div> 
                </div>
              <!--  <script type="text/javascript" src="jquery.js"></script>-->
                <script type="text/javascript">
                  $(document).ready(function()
                  {
                  $(document).click(function(event)
                  {

                        if (event.target.id=="1")
                       { $("#t1").css("visibility","visible");
                          $("#t2").css("visibility","hidden");
                        }                     
                     else if (event.target.id=="2")
                       { $("#t2").css("visibility","visible");
                        $("#t1").css("visibility","hidden");                              
                       }
                }); 
                });
                </script>
  <!--<script type="text/javascript" src="jquery.js"></script>-->
  <script>
  function addc(i)
  {
    var dob=document.getElementById('dob').value;
    var dor=document.getElementById('dor').value;
$.post('add_cart.php',{data:i,dob:dob,dor:dor},function(data){
data=$.trim(data);
if(data=="d")
alert("Please select a valid booking date and a later return date.");
else if(data=="n")
alert("Car not available on the specified dates.");
else
alert("Successfully added to cart.");

});

  }
  </script>
  <script type="text/javascript">
 //minimum date of booking
 $( function() {
        var d=new Date();
        var month=d.getMonth()+1;
        var day =d.getDate();
        var year =d.getFullYear();
        if(month<10)
          month='0'+month.toString();
        if(day<10)
          day='0'+day.toString();
        var md= year+'-'+month+'-'+day;
        $('#dob').attr('min',md);
             } );
 //minimum date of return
$( function() {
        var dd=new Date();
        var emonth=dd.getMonth()+1;
        var eday =dd.getDate()+1;
        var eyear =dd.getFullYear();
        if(emonth<10)
          emonth='0'+emonth.toString();
        if(eday<10)
          eday='0'+eday.toString();
        var ed= eyear+'-'+emonth+'-'+eday;
        $('#dor').attr('min',ed);
             } );

  </script> 
  </div>
</html>
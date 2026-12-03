<?php
 include'connection.php';
 include 'header.php';
 include 'design.php';
session_start();



if(!empty($_SESSION['login']))
{
  
header('Refresh:0;url=customer_profile.php');
  } if(isset($_POST['book_order.php'])) { ?> <input type="text" name="book_order" value="book_order" hidden>
    
    <?php }
    else
    {

      
    }

    
    
 ?>
<html>
<div align="center">
 <body>

  <form method="POST" id="lform" action="customer_login_validate.php">


             <div class="tile is-3">
        <article class="tile is-child notification is-light">
            <p class="title">CUSTOMER LOGIN</p>
            <p class="subtitle">

          <p class="control has-icon">
            <input class="input" type = "text" name="username" placeholder= "Enter username" required=""> 
            <span class="icon is-small">
            <i class="fa fa-envelope"></i>
            </span>
          </p>
          
   

          <p class="control has-icon">
           <input class="input" type= "password" name="password" placeholder="Enter password" required="">
            <span class="icon is-small">
            <i class="fa fa-lock"></i>
            </span>
          </p>
          
          <p class="control">
                  <a href="customer_registration.php">REGISTER</a>
          <div class="control"> <input class="button is-success" type= "submit" value="LOGIN"  > </div>
  
            </p>
        </p>          
        </article>
      </div>
          



    
    
  </form> 



 </body>
</div>
</html>
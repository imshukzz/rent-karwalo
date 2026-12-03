<?php
include 'connection.php';
include 'design.php';
include 'admin_head.php';
?>

<html>
<div align="center">
<body> 
  <form method="POST" action="admin_login_validate.php">

    <div class="tile is-3">
 <article class="tile is-child notification is-light" align="center">
            <p class="title">ADMIN LOGIN</p>
            <p class="subtitle"></p>


    USERNAME:         <p class="control has-icon">
            <input class="input" type = "text" name="username" placeholder= "Enter username" required>  
            <span class="icon is-small">
            <i class="fa fa-envelope"></i>
            </span>
          </p>
  
    PASSWORD: 
          <p class="control has-icon">
           <input class="input" type= "password" name="password" placeholder="Enter password " required>            

            <span class="icon is-small">
            <i class="fa fa-lock"></i>
            </span>
          </p> 
    <input class="button is-danger" type= "submit" value="LOGIN"  >
    </article>
  </form>
  </div>

<footer class="footer">
  <div class="content has-text-centered">
    <p>
      <strong>RENT KARWALO</strong> by Sharifa Tungekar, Shalu Singh and Shubhanshu Shukla 
  </br> </br>
      <a href="homepage.php">Home Page</a>
  </div>
</footer>

</body>
</html>

<?php
  include "header.php";   // brings in the <head>, the CSS link and the nav
  //require "functions.php"; // helper functions — page is useless without them
?>

  <h1>My Page</h1>
  <p class="success">Your own page content goes here.</p>
  <form action="welcome.php" method="POST">
  	  <label for="user">username</label>
	  <input type="text" placeholder="username" name="username" id="user">
	  <label for="pass">password</label>
	  <input type="password" placeholder="password" name="password" id="pass">
	  <button type="submit">Submit</button>
  </form>

<?php 
	include "footer.php"; 
?>

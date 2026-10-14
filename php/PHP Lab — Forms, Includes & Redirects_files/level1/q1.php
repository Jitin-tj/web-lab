<?php
  include "header.php";   // brings in the <head>, the CSS link and the nav
  //require "functions.php"; // helper functions — page is useless without them
?>

  <h1>My Page</h1>
  <p class="success">Your own page content goes here.</p>
  <form action="form.php" method="GET">
  	<label for="user">name</label>
	  <input type="text" placeholder="name" name="name" id="user">
	  <button type="submit">Submit</button>
  </form>

<?php 
	include "footer.php"; 
?>

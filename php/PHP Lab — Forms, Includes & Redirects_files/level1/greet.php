<?php
  include "header.php";   // brings in the <head>, the CSS link and the nav
  //require "functions.php"; // helper functions — page is useless without them
?>

  <h1>My Page</h1>
  <p class="success">Your own page content goes here.</p>
  <form action="greet.php" method="GET">
	  <label for="user">name</label>
	  <input type="text" placeholder="name" name="name" id="user">
	  <button type="submit">Submit</button>
  </form>
  <?php
	$name = $_GET["name"];
	if (isset($name)) { 
		echo"Hello $name";
	}
	
   ?>
<?php 
	include "footer.php"; 
?>

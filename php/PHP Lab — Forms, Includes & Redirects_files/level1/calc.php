<?php
  include "header.php";   // brings in the <head>, the CSS link and the nav
  //require "functions.php"; // helper functions — page is useless without them
?>

  <h1>My Page</h1>
  <p class="success">Your own page content goes here.</p>
  <form action="calc2.php" method="POST">
  	  <label for="num1">Enter 1st number</label>
	  <input type="number" placeholder="number 1" name="num1" id="num1">
  	  <label for="op">select the oparator</label>
	  <select id="op" name="op">
	  	<option>select oparator</option>
	  	<option value="+">+</option>
	  	<option value="-">-</option>
	  	<option value="*">*</option>
	  	<option value="/">/</option>
	  </select>
	  <label for="num2">Enter 2st number</label>
	  <input type="number" placeholder="number 2" name="num2" id="num2">
	  <button type="submit">Submit</button>
  </form>
  
<?php 
	include "footer.php"; 
?>

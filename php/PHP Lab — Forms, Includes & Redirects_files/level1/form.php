<?php
  include "header.php";   // brings in the <head>, the CSS link and the nav
  //require "functions.php"; // helper functions — page is useless without them
?>
<?php
	$name = $_GET["name"];
	if (isset($name)) { 
		echo"Hello $name";
	}
	
?>
<?php 
	include "footer.php"; 
?>

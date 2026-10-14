<?php
  include "header.php";   // brings in the <head>, the CSS link and the nav
  //require "functions.php"; // helper functions — page is useless without them
?>
<?php
	$username = $_POST["username"];
	$password = $_POST["password"];
	if ($password == "20072007") { 
		echo"Hello $username";
	}else{
		echo"password is not correct";
	}
	
?>
<?php 
	include "footer.php"; 
?>

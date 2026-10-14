
<?php
  include "header.php";   // brings in the <head>, the CSS link and the nav
  //require "functions.php"; // helper functions — page is useless without them
?>
<?php
	if ($_SERVER['REQUEST_METHOD'] == 'POST'){ 
		$num1 = $_POST["num1"];
		$op = $_POST["op"];
		$num2 = $_POST["num2"];
		$result = 0;
		$flag = true;
		switch($op){
			case "+":
				$result = $num1+$num2;
				break;
			case "-":
				$result = $num1-$num2;
				break;
			case "*":
				$result = $num1*$num2;
				break;
			case "/":
				$result = $num1/$num2;
				break;	
		}
		if($num2 == 0){
			echo"division is not possible by 0";
			$flag = false;
		}
		if($flag){
			echo "Result $num1 $op $num2 = $result";
		}
	}else{
		echo"required every input";
	}
	
?>
<?php 
	include "footer.php"; 
?>


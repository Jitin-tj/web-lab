<!DOCTYPE html>
<html>
<head>
	<title>Calculator</title>
</head>
<body>
	<h1>Calculator</h1>
	<form action="rc2.php" method="POST">
		  <label for="num1">Enter 1st number</label>
		  <input type="number" placeholder="number 1" name="num1" id="num1"><br>
		  <label for="op">select the oparator</label>
		  <select id="op" name="op">
		  	<option>select oparator</option>
		  	<option value="+">+</option>
		  	<option value="-">-</option>
		  	<option value="*">*</option>
		  	<option value="/">/</option>
		  </select><br>
		  <label for="num2">Enter 2st number</label>
		  <input type="number" placeholder="number 2" name="num2" id="num2"><br>
		  <button type="submit">Submit</button>
	</form>
	<?php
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
			echo"<p>can't devide by zero</p>";
			$flag = false;
		}
		if($flag){
			echo "<p>$num1 $op $num2 = $result</p>";
		}else{
			echo "<p>required all input</p>";
		}
	?>
	
</body>
</html>

<!DOCTYPE html>
<html>
<head>
	<title>Registration</title>
</head>
<body>
	<h1> Student Registration</h1>
	<form action="rc5.php" method="POST">
		<label for="name">Name</label><br>
		<input type="text" id="name" placeholder="Name" name="name"><br>
		<label for="address">Address</label><br>
		<input type="text" name="address" id="address"><br>
		<label for="email">Email</label><br>
		<input type="email" name="email" id="email"><br>
		<label for="phone">Phone number</label><br>
		<input type="number" name="phone" id="phone"><br>
		<label for="dob">Date of birth</label><br>
		<input type="date" name="dob" id="dob"><br>
		<label for="program">Program</label><br>
		<select name="program" id="program"><br>
		  	<option value="BCA">BCA</option>
		  	<option value="BCOM">BCOM</option>
		  	<option value="BSC">BSC</option>
	  	</select><br>
		<label for="batch">Batch</label><br>
		<select id="batch" name="batch">
			<option value="2026">2026</option>
		  	<option value="2025">2025</option>
		  	<option value="2024">2024</option>
		  </select><br>
		<br><br><button>Submit</button><br><br>
	</form> 
	<hr>
	<hr>
	<?php
		$name = $_POST["name"];
		$address = $_POST["address"];
		$email = $_POST["email"];
		$phone = $_POST["phone"];
		$dob = $_POST["dob"];
		$batch = $_POST["batch"];
		$program = $_POST["program"];
		
		echo "Name: $name<br>";
		echo "address: $address<br>";
		echo "email: $email<br>";
		echo "phone: $phone<br>";
		echo "dob: $dob<br>";
		echo "batch: $batch<br>";
		echo "program: $program<br>";
		
	?>
</body>
</html>

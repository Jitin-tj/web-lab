<!DOCTYPE html>
<html>
<head>
	<title>Document</title>
</head>
<body>
	<h1>Welcome User</h1>
	<h3><u>Update or Delete student log</u></h3>
	<fieldset style="display: flex; flex-direction: column; justify-content: center; align-items: center; border-radius: 30px;">
		<legend>Update Student Log</legend>
		<p><u>Update the student details</u></p>
		<form action="new.php" method="POST">
			<label for="name">Name</label>
			<input type="text" name="name" id="name" placeholder="Name">
			<label for="branch">Branch</label>
			<input type="text" name="branch" id="branch" placeholder="Branch">
			<label for="mark">Mark</label>
			<input type="number" name="mark" id="mark" placeholder="Mark">
			<label for="name">City</label>
			<input type="text" name="city" id="city" placeholder="City">
			<br><br><button>Upload</button><br><br>
		</form><br>
		.<br>
		<a href="index.php"><button>back to page</button></a>
	</fieldset><br><br>
</body>
</html>
<?php	
	$name = $_POST["name"];
	$branch = $_POST["branch"];
	$mark = $_POST["mark"];
	$city = $_POST["city"];
	
	$con = mysqli_connect("localhost","sgc","sgc","college");
	if(!$con){
		die("connection is faild".mysqli_connect_error());
	}
        if(isset($_POST["name"]) && isset($_POST["branch"]) && isset($_POST["mark"]) && isset($_POST["city"])){
		$res = mysqli_query($con,"INSERT INTO students(name, branch, marks, city) VALUES('$name', '$branch', $mark, '$city')");
		if($res){
			echo "<br>Student log uploded sucessfully<br>";
		}else{
			echo "<br>sorry something went wrong<br>";
		} 
	}else{
		echo "All fiels are required required";
	}
	
?>

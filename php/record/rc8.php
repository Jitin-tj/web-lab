<!DOCTYPE html>
<html>
<head>
	<title>Document</title>
</head>
<body>
	<h1>ABC Students</h1>
	<h3><u>Search for students</u></h3>
	<fieldset style="display: flex; flex-direction: column; justify-content: center; align-items: center; border-radius: 30px;">
		<legend>Search student Log</legend>
		<p><u>search the student details</u></p>
		<form action="rc8.php" method="POST">
			<label for="id">id</label>
			<input type="number" id="id" placeholder="username" name="id">
			<br><br><button>Search</button><br><br>
		</form><br>
	</fieldset><br><br>
	
</script>
</body>
</html>
<?php	
	$id = $_POST["id"];
	
	$con = mysqli_connect("localhost","sgc","sgc","students_db");
	if(!$con){
		die("connection is faild".mysqli_connect_error());
	}
	if(isset($_POST["id"])){
		$res = mysqli_query($con,"SELECT * FROM students WHERE id = $id");
		if($res){
			echo "<table border='1'> <thead> <tr> <th>Student Id</th> <th>Name</th> <th>age</th> <th>Gender</th> <th>Mark</th> <th>Email</th> <th>Phone NO</th> <th>City</th> </tr> </thead> <tbody>";
			while($row = mysqli_fetch_row($res)){
				echo "<tr>";
				for($i = 0; $i < 9; $i++){
					echo"<td>$row[$i]</td>";
				}
				echo "</tr>";
			}
			mysqli_close($con);
			echo "</tbody> </table>";
		}else{
			echo "<br>sorry something went wrong<br>";
		} 
	}else{
		echo "Id are required";
	}
	
?>

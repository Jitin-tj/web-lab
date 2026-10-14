<!DOCTYPE html>
<html>
<head>
	<title>MYSQL</title>
</head>
<body>
	<table border="1">
		<tr>
			<th>id</th>
			<th>name</th>
			<th>age</th>
			<th>gender</th>
			<th>course</th>
			<th>mark</th>
			<th>email</th>
			<th>phone</th>
			<th>city</th>
		</tr>
		<?php
		$con = mysqli_connect("localhost","sgc","sgc","students_db");
		if(!$con){
			die("connection is faild".mysqli_connect_error());
		}
		echo "connection established<br><br>";
		$result = mysqli_query($con,"SELECT * FROM students");
		while($row = mysqli_fetch_array($result)){
			echo "<tr>";
			for($i = 0; $i < 9; $i++){
				echo"<td>$row[$i]</td>";
			}
			echo "</tr>";
		}
		mysqli_close($con);
		?>
	</table>
</body>
</html>

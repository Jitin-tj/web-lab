<!DOCTYPE html>
<html>
<head>
	<title>MYSQL</title>
</head>
<body>
	<h1>Student List</h1>
	<table border="1">
		<thead>
			<tr>
				<th>Id</th>
				<th>Name</th>
				<th>Branch</th>
				<th>mark</th>
				<th>City</th>
				
			</tr>
		</thead>
		<tbody>
			<?php
			$field = ["id","name","branch","marks","city"];
			$con = mysqli_connect("localhost","sgc","sgc","college");
			if(!$con){
				die("connection is faild".mysqli_connect_error());
			}
			$result = mysqli_query($con,"SELECT * FROM students");
			while($row = mysqli_fetch_assoc($result)){
				echo "<tr>";
				for($i = 0; $i < 5; $i++){
					$value = $field[$i];
					echo"<td>$row[$value]</td>";
				}
				echo "</tr>";
			}
			mysqli_close($con);
			?>
		</tbody>
	</table>
</body>
</html>

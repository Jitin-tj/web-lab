<!DOCTYPE html>
<html>
<head>
	<title>Document</title>
</head>
<body>
	<fieldset style="display: flex; flex-direction: column; justify-content: center; align-items: center; border-radius: 30px;" id="delete">
		<legend>Delete Product Log</legend>
		<p><u>Delete the product details</u></p>
		<form action="rc9.php" method="POST">
			<label for="id">id</label>
			<input type="number" id="id" placeholder="product id" name="id">
			<br><br><button>Delete</button><br><br>
		</form><br>
	</fieldset><br><br>
<?php	
	$id = $_POST["id"];
	
	$con = mysqli_connect("localhost","sgc","sgc","labcycle2");
	if(!$con){
		die("connection is faild".mysqli_connect_error());
	}
	 if(isset($_POST["id"])){
		$res = mysqli_query($con,"DELETE FROM part WHERE pid = $id");
		if($res){
			echo "<br>product log deleted sucessfully<br>";
		}else{
			echo "<br>sorry something went wrong<br>";
		} 
	}else{
		echo "Product Id are required";
	}	
?>
<?php
	$res = mysqli_query($con,"SELECT * FROM part");
	if($res){
		echo "<table border='1'> <thead> <tr> <th>Product Id</th> <th>Product Name</th> <th>Color</th> <th>Price</th> </tr> </thead> <tbody>";
		while($row = mysqli_fetch_row($res)){
			echo "<tr>";
			for($i = 0; $i < 4; $i++){
				echo"<td>$row[$i]</td>";
			}
			echo "</tr>";
		}
		mysqli_close($con);
		echo "</tbody> </table>";
	}else{
		echo "<br>sorry something went wrong<br>";
	} 
?>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
	<title>Document</title>
</head>
<body>
	<h1>Welcome User</h1>
	<h3><u>Update or Delete student log</u></h3>
	<fieldset style="display: flex; flex-direction: column; justify-content: center; align-items: center; border-radius: 30px;" id="update">
		<legend>Update Student Log</legend>
		<p><u>Update the student details</u></p>
		<form action="updateDelete.php" method="POST">
			<label for="id">id</label>
			<input type="number" id="id" placeholder="username" name="id">
			<label for="name">Name</label>
			<input type="text" name="name" id="name" placeholder="Name">
			<input type="radio" value="update" name="submission" checked>
			<br><br><button>Update</button><br><br>
		</form><br>
		<button style="border:none;" onclick="change('delete')">Delete Student Log</button><br>.<br>
		<a href="index.php"><button>back to page</button></a>
	</fieldset><br><br>
	<fieldset style="display: none; flex-direction: column; justify-content: center; align-items: center; border-radius: 30px;" id="delete">
		<legend>Delete Student Log</legend>
		<p><u>Delete the student details</u></p>
		<form action="updateDelete.php" method="POST">
			<label for="id2">id</label>
			<input type="number" id="id2" placeholder="username" name="id">
			<label for="name2">Name</label>
			<input type="text" name="name" id="name2" placeholder="Name">
			<input type="radio" value="delete" name="submission" checked>
			<br><br><button>Delete</button><br><br>
		</form><br>
		<button style="border:none;" onclick="change('update')">update Student Log</button><br>.<br>
		<a href="index.php"><button>back to page</button></a>
	</fieldset><br><br>
<script>
function change(type){
	if(type == "delete"){
		document.getElementById("update").style.display = "none";
		document.getElementById("delete").style.display = "flex";
	}else{
		document.getElementById("update").style.display = "flex";
		document.getElementById("delete").style.display = "none";
	}
}

</script>
</body>
</html>
<?php	
	$name = $_POST["name"];
	$id = $_POST["id"];
	$submission = $_POST["submission"];
	
	$con = mysqli_connect("localhost","sgc","sgc","college");
	if(!$con){
		die("connection is faild".mysqli_connect_error());
	}
	 if($submission == "update") {
		if(isset($_POST["id"])){
			$res = mysqli_query($con,"UPDATE students SET name = '$name' WHERE id = $id");
			if($res){
				echo "<br>Student log updated sucessfully<br>";
			}else{
				echo "<br>sorry something went wrong<br>";
			} 
		}else{
			echo "Name and id are required";
		}
	} else {
		if(isset($_POST["id"])){
			$res = mysqli_query($con,"DELETE FROM students WHERE id = $id");
			if($res){
				echo "<br>Student log deleted sucessfully<br>";
			}else{
				echo "<br>sorry something went wrong<br>";
			} 
		}else{
			echo "Name and id are required";
		}
	} 
	
?>

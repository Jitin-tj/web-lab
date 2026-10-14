<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
	<title>Document</title>
</head>
<body>
<?php	
	if(empty($_SESSION["name"])){
		header("Location:rc10.php");
	}else {
		echo "<br><h1>WELCOME USER:". $_SESSION["name"]."</h1><br>";
	}
	
?>
<a href="logout.php"><button><h1>LOG OUT</h1></button></a>
</body>
</html>

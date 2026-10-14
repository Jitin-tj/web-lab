
<?php
$con = mysqli_connect("localhost","sgc","sgc","students_db");
if(!$con){
	die("connection is faild".mysqli_connect_error());
}
echo "connection established<br>";
$result = mysqli_query($con,"DELETE FROM students WHERE id = 5");
if(!$result){
	echo "Error".mysqli_error();
}
/*while($row = mysqli_fetch_array($result)){
	echo "$row['name']";
}*/
?>
	

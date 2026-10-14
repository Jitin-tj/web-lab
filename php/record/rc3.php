<?php
$student = ["Jithin"=>50, "Amber"=>40, "Rover"=>45, "casca"=>53];
arsort($student);
foreach($student as $person => $mark){
	echo "$person : $mark <br>";
}
?>

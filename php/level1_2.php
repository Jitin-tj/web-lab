<?php
$members = ["ravi","manu","seban","sarath"];
$name = "SaRatH";
echo "type: $name : ";
if(in_array(strtolower($name),$members)){
	echo "Access garnted<br>";
}else{
	echo "Access denied<br>";
}
?>

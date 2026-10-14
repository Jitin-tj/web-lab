<?php
function find($arr, $value){
	if(array_key_exists($value,$arr)){
		echo"person: $value found $arr[$value]<br>";
	}else{
		echo"person: $value not found<br>";
	}
}
$contact = ["jithin"=>701266, "Jithu"=>975433, "Sonu"=>785689];
arsort($contact);
foreach($contact as $key => $value){
	echo "$key : $value<br>";
}
echo"<br>";
find($contact, "Jithu");
find($contact, "jithin");
find($contact, "Jerin"); 
?>

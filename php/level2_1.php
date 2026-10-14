<?php
$word = "baNAna";
$wordArr = str_split(strtolower($word));
$frequency = array();
foreach($wordArr as $char){
	if(!array_key_exists($char, $frequency)){
		$frequency += [$char => 1];
	}else{
		$frequency[$char] += 1;
	}
}
arsort($frequency);
echo "character count in word :  $word<br>";
foreach($frequency as $char => $count){
	echo "$char: $count &nbsp;&nbsp;&nbsp;";
}
?>

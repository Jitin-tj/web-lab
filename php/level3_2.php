<?php
$text = "jithin,58,A,";
$len = strlen($text);
$text1 = $text;
for($i = 0; $i < 3; $i++){
	$pos = strpos($text,",");
	$text1 = substr($text1,0,$pos);
	echo "$text1<br>";
}

?>

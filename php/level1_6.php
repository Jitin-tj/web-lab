<?php
$stock = array("pen","pencil","book");
$delivery = array("pen","tape","book","marker");
$count = 0;
foreach($delivery as $item){
	if(in_array($item, $stock)){
		echo "$item : in stock<br>";
		continue;
	}
	echo "$item : not in stock &nbsp;&nbsp;&nbsp;&nbsp;";
	echo "+$item . ".++$count."new<br>";
	array_push($stock, $item);
}
?>

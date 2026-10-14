<?php
$score = [5,150,90,84,240,60,53,30,10];
rsort($score);
$rank = 1;
foreach($score as $val){
	echo"Rank $rank: $val, &nbsp;&nbsp;&nbsp;&nbsp;";
	$rank++;
}
?>

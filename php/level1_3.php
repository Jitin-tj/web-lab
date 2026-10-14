<?php
$menu = ["Dosa"=>18,"Appam"=>20,"Porotta"=>15,"Tea"=>10,"Cofee"=>12];
asort($menu);
foreach($menu as $dish => $price){
	echo $dish." = ₹".$price."<br>";
}
?>

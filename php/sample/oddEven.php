<?php 
$num = 3;
$flag = false;
for($i=2;$i<$num/2;$i++){
	if($num%$i == 0){
		$flag=true;
		break;
	}		
}
$flag ? print "$num is not prime" : print "$num is prime";
?>

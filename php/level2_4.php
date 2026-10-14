<?php
//function to be executed
function prior1(){
	echo "priory 1<br>";
}
function prior2(){
	echo "priory 2<br>";
}
function prior3(){
	echo "priory 3<br>";
}
function prior4(){
	echo "priory 4<br>";
}
function prior5(){
	echo "priory 5<br>";
}
function normal1(){
	echo "priory 6<br>";
}
function normal2(){
	echo "priory 7<br>";
}


$list = ["prior1","prior2","prior3","prior4","prior5","normal1","normal2"]; //prority list
function allocator(&$arr){
	echo "$arr[0] <br>";
	while(array_shift($arr)){
		$arr[0]();
	}	
}
allocator($list);
?>

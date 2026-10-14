<?php
$rawdata = file_get_contents('php://input');
$data = json_decode($rawdata,true);
echo"Name: ". $data[0]."\n";
echo"Age : ".$data[1];
?>

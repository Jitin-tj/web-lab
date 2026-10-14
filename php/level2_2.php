<?php
function mailValidator($mail){
	$pos = strpos($mail, "@");
	$domain;
	if($pos){
		$domain = substr($mail,$pos + 1, strlen($mail) - 1);
		if($domain == "partner.com"){
			echo '"'.$mail.'"'." &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Domain:[ $domain ] &nbsp;&nbsp;&nbsp; Accepted<br><br>";
			return true;
		}else{
			echo '"'.$mail.'"'." &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Domain:[ $domain ] &nbsp;&nbsp;&nbsp; Not Approved domain<br><br>";
			return false;
		}
		
	}else{
		echo '"'.$mail.'"'.": &nbsp;&nbsp invaild mail<br><br>";
		return false;
	}
}

$mail = "hello@gmail.com";
$mail2 = "@samsung.com";
$mail3 = "bingo@yahoo.com";
$mail4 = "bingo@partner.com";
mailValidator($mail);
mailValidator($mail2);
mailValidator($mail3);
mailValidator($mail4);
?>

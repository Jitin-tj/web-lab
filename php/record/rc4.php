<!DOCTYPE html>
<html>
<head>
	<title>Feedback form</title>
</head>
<body>
	<h1>feedback</h1>
	<form action="rc4.php" method="GET">
		<label for="feedback">Feedback your experience</label><br>
		<textarea id="feedback" placeholder="Feedback" name="feedback" cols="80" rows="15"></textarea><br><br>
		<label for="r1">Poor</label>
		<input type="radio" value="poor" name="rating" id="r1">&nbsp;&nbsp;&nbsp;
		<label for="r2">Avrage</label>
		<input type="radio" value="avrage" name="rating" id="r2">&nbsp;&nbsp;&nbsp;
		<label for="r3">Good</label>
		<input type="radio" value="good" name="rating" id="r3">&nbsp;&nbsp;&nbsp;
		<label for="r4">Outstanding</label>
		<input type="radio" value="outstanding" name="rating" id="r4">&nbsp;&nbsp;&nbsp;
		<br><br><button>Submit</button><br><br>
	</form> 
	<hr>
	<hr>
	<?php
		$feedback = $_GET["feedback"];
		$rating = $_GET["rating"];
		echo "User Feedback: $feedback<br><br>";
		echo "Rating: $rating";
	?>
</body>
</html>

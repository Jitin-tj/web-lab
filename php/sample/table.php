<!DOCTYPE html>
<html>
<head>
	<title>document</title>
</head>
<body>
	<table border="1">
		<tr>
			<th>No</th>
			<th>Fruits</th>
		</tr>
		<?php
		$fruits = ["apple","orange","mango","banana","grapes","watermelon"];
		$count = 1;
		foreach($fruits as $fruit){
			echo "<tr><td>$count</td><td>$fruit</td></tr>";
			$count++;
		}
		?>
	</table>
</body>
</html>

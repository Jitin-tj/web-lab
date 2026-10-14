<!DOCTYPE html>
<html>
<head>
  <title>Sample</title>
  <link rel="stylesheet" href="style.css">
  <style>
  	*{
  		color: #fff;
  	}
  	body{
  		background-color: #100431;
  		margin: 0;
  		padding: 0;
  		box-sizing: border-box;
  	}header{
  		display: flex;
  		flex-direction: row;
  		align-items: center;
  		justify-content: space-between;
  		padding-left: 100px;
  		padding-right: 100px;
  		padding-top: 20px;
  	}header a{
  		text-decoration: none;
  		color: #fff;
  		border: 1px solid #fff;
  		width: 80px;
  		height: 30px;
  		display: flex;
  		align-items: center;
  		justify-content: center;
  		border-radius: 20px;
  	}header a:hover{
  		background-color: #fff;
  	}header img{
  		width: 80px;
  		height: 80px;
  		border: 1px solid #fff;
  		border-radius: 50px;
  		
  	}#content{
  		width:100%;
  		height: 80vh;
  	}footer{
  		position: absolute;
  		display: flex;
  		bottom: 0;
  		right: 0;
  		width: 100vw;
  		text-align: center;
  		margin-bottom: 50px;
  		align-items: center;
  		justify-content: center;
  	}#content{
  		width: 90vw;
  		height: 50vh;
  		margin: auto;
  		text-align: center;
  		border: 1px solid #fff;
  		border-radius: 20px;
  		margin-top: 100px;
  		box-shadow: 10px 10px #ffffff14;
  	}
  </style>
</head>
<body>
<header>
	<?php 
		include "header.php";
	?>
</header><br>
<div id="content">
	<?php 
		require "content.php";
	?>
</div>
	<?php 
		include "footer.php";
	?>
</body>
</html>

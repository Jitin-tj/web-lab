<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
	<title>Document</title>
</head>
<body>
	<h1>Welcome User</h1>
	<fieldset style="display: flex; flex-direction: column; justify-content: center; align-items: center; border-radius: 30px;" id="signup">
		<legend>Create Account</legend>
		<form action="rc10.php" method="POST">
			<label for="username">Name</label>
			<input type="text" id="username" placeholder="username" name="username">
			<label for="pass">Password</label>
			<input type="password" name="pass" id="pass" placeholder="Password">
			<label for="email">Email</label>
			<input type="email" name="email" id="email" placeholder="Email">
			<input type="radio" value="signup" name="submission" checked>
			<br><br><button>Create Account</button><br><br>
		</form><br><br>
		<button style="border:none;" onclick="change('login')">Already have an accound, logn</button>
	</fieldset> 
	<fieldset style="display: none; flex-direction: column; justify-content: center; align-items: center; border-radius: 30px;" id="login">
		<legend>Login to your Account</legend>
		<form action="rc10.php" method="POST">
			<label for="username2">Name</label>
			<input type="text" id="username2" placeholder="username" name="username">
			<label for="pass2">Password</label>
			<input type="password" name="pass" id="pass2" placeholder="Password">
			<input type="radio" value="login" name="submission" checked>
			<br><br><button>Login</button><br><br>
		</form><br><br>
		<button style="border:none;" onclick="change('signup')">Don't have have an accound, Create account</button>
	</fieldset> 
<?php	
	$con = mysqli_connect("localhost","sgc","sgc","labcycle2");
	
	$name = trim($_POST["username"]);
	$email = trim($_POST["email"]);
	$submission = $_POST["submission"];
	
	if(!$con){
		die("connection is faild".mysqli_connect_error());
	}
	//echo "connection established<br><br>";
	if($_SERVER["REQUEST_METHOD"] == "POST"){
		if($submission == "signup") {
			//echo "signup";
			if(empty($name) || empty($_POST["pass"]) || empty($email)){
				echo "<br>All details are required<br>";
			}else{
				$password = password_hash(trim($_POST["pass"]), PASSWORD_DEFAULT);
				$res = mysqli_query($con, "SELECT username FROM accound WHERE username = '$name'");
				if($res){
					if(mysqli_num_rows($res) > 0){
						echo "<br>Account Already exist use another username<br>";
					}else {
						$res = mysqli_query($con,"INSERT INTO accound (username, password, email) VALUES ('$name','$password','$email')");
						if($res){
							echo "<br>Account created sucessfully login to continue.<br>";
						}else {
							echo "<br>Sorry Something Went Wrong<br>";
						}
					}
				}else {
					echo "<br>Sorry Something Went Wrong<br>";
				}
			}
		}else {
			//echo "login";
			if(empty($name) || empty($_POST["pass"])){
				echo "<br>All details are required<br>";
			}else {
				$res = mysqli_query($con, "SELECT password FROM accound WHERE username = '$name'");
				if($res){
					if(mysqli_num_rows($res) > 0){
						$log = mysqli_fetch_array($res);
						if(password_verify($_POST['pass'], $log['password'])){
							$_SESSION["name"] = $name;
							header("Location: welcome.php");
						}
					}else {
						echo "<br>Incorrect username or password<br>";
					}
				}else {
					echo "<br>Sorry Something Went Wrong<br>";
				} 
			}
		} 
	} 
	
?>
<script>
function change(type){
	if(type == "login"){
		document.getElementById("signup").style.display = "none";
		document.getElementById("login").style.display = "flex";
	}else{
		document.getElementById("signup").style.display = "flex";
		document.getElementById("login").style.display = "none";
	}
}

</script>
</body>
</html>

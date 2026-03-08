<?php include "includes/header.php"; ?>
<?php include "src/Class_User.php"?>

<body>
<?php include "includes/menu.php"; ?>
		
<div id="wrapper-header">
<div id="header-User"><h1> </h1>
</div></div> <!-- End of wrapper-header-->

<div id="wrapper-content"><div id="wrapper-menu-page"></div>
<div id="content">
	<?php
					$saved_username = "";
					$saved_password = "";
					if(isset($_COOKIE["Remember_Username"]) AND
					   isset($_COOKIE["Remember_Password"]))
					{
						$saved_username = $_COOKIE["Remember_Username"];
						$saved_password = $_COOKIE["Remember_Password"];
					}
					if(isset($_GET['Timeout'])){
						echo "<font color=#CC0000>Session expired due to inactivity.";
						echo "<br>Please log in again!</font>";
					}
					if(!isset($_SESSION)){
						session_start();
					}
					
					
					if(isset($_POST['submit']))
					{
						$checkbox = null;
						$username = $_POST['username'];
						$password = $_POST['password'];
						if(isset($_POST["Remember_Me"])){
							$checkbox = $_POST["Remember_Me"];
						}
						
												
						if(USER::Login($username, $password))
						{
							if(isset($checkbox)){
								$expiration = time() + (60*60*24*365);//1 year
								setcookie("Remember_Username", $username, $expiration);
								setcookie("Remember_Password", $password, $expiration);
							}
						
							$_SESSION['USERNAME'] = $username;
							$_SESSION['USER_ID']  = User::Get_VALUE("User_ID", $username);
							
							header('Location: Member/index.php');
							
						}else{
							echo "<font color=#CC0000> Error: Invalid Username or Password ! </font>";
						}
			
					}
				?>


		<div class="card">
			<!-- Card Header -->
			<div class="card-header">
				
				<div class="row justify-content-center">
				<div class="col-md-4"></div>
				<div class="col-md-4"><img src="images/user-password.png" height="100px" width="100px;"></div>
				<div class="col-md-4"></div>
				</div>
			</div>
			<!-- Card Body -->
			<div class="card-body">
				<form action = "#" method = "POST">
					<!-- Username -->
					<div class="row">
					<div class="col-sm-12">
					<label for = 'username' style= 'float:left'><strong>Username</strong></label><br><br>
					<input type = 'text' name='username' <?php echo "value='".$saved_username."'"; ?> class = 'form-control' required>
					<br>
					</div></div>
					<!-- Password -->
					<div class="row">
					<div class="col-sm-12">
					<label for = 'password' style= 'float:left'><strong>Password</strong></label><br><br>
					<input type = 'password' name='password' <?php echo "value='".$saved_password."'"; ?> class = 'form-control' required>
					<br>
					</div></div>
					<!-- checkbox Remember Me & button Submit -->
					<div class="row">
					<!-- Remember Me -->
					<div class="col-md-6 align-items-center remember">
					<input type="checkbox" name="Remember_Me" <?php echo (!empty($saved_username))? "checked":""; ?>>    Remember Me
					</div>
					<!-- Submit -->
					<div class="col-md-6">
					<input type = 'submit' name = 'submit' value = 'Login' class="float-right "> 
					</div>
					
					</div>
				</form>
			</div>
			<!-- Card Footer -->
			<div class="card-footer">
				<div class="d-flex justify-content-center links">Don't have an account? <a href="register.php"> Sign Up</a></div>
				<div class="d-flex justify-content-center"><a href="reset_password.php">Forgot your password?</a></div>
			</div>
		</div><!-- End Card -->

</div><!-- End of content-->
</div><!-- End of wrapper-content-->

<?php include "includes/footer.php"?>
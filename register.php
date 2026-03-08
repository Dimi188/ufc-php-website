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
					
					if(isset($_POST['submit']))
					{
						$username = $_POST['username'];
						$password = $_POST['password'];
						$email    = $_POST['email'];
						
						if(User::Contains('Username', $username))
						{
							echo "<font color=#CC0000> Error: This username already exists ! </font>";
						}
						if(User::Contains('Email', $email))
						{
							echo "<font color=#CC0000>Error: This email already exists !</font>";
						}
						if(!User::Contains('Username', $username) &&
						   !User::Contains('Email', $email))
						{
							$user = new User($email, $username, $password);
							$user->Save();
							echo "Your account is successfully created !";
						}
					}
					
					
				?>
				<form action = '#' method = 'post' onsubmit="return verifyCaptcha();">
						<div class="form-group" >
						<label for = 'username' style= 'float:left'>Username</label>
						<input type = 'text' name='username' class = 'form-control' required>
						
						<label for = 'password' style= 'float:left'>Password</label>
						<input type = 'password' name='password' class = 'form-control' required>
						
						<label for = 'email' style= 'float:left'>Email</label>
						<input type = 'email' name='email' class = 'form-control' required>
						
						<input type = 'submit' name = 'submit' value = 'Register'>
		
						</div>
					</form>
					


</div><!-- End of content-->
</div><!-- End of wrapper-content-->

<?php include "includes/footer.php"?>
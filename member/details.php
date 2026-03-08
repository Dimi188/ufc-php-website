<?php include "includes/header.php"; ?>
<?php include "../src/Class_Fighter.php"; ?>

<body>
<?php include "includes/menu.php"; ?>
		
<div id="wrapper-header">
<div id="header-Fighters"><h1> </h1>
</div></div> <!-- End of wrapper-header-->

<div id="wrapper-content"><div id="wrapper-menu-page"></div>
<div id="content">
					<?php 
	
						if(!isset($_SESSION)){
							session_start();
						}
					
						if(isset($_GET['Fighter_ID']))
						{
							$User_ID = $_SESSION['USER_ID'];
							$Fighter_ID = $_GET['Fighter_ID'];
						}
						if(isset($_POST["Rating"]))
						{
							$stars = $_POST["Rating"];
							$comments = $_POST["Comment"];
							Ratings::Set_Rating($User_ID, $Fighter_ID, $stars, $comments);
						}
						if(isset($_POST["FavoriteForm"]))
						{					
							if(isset($_POST["Checkbox"]) && !Favorites::Is_Favorite($User_ID, $Fighter_ID)){
								Favorites::ADD_Favorite($User_ID, $Fighter_ID);
							}else{
								Favorites::DELETE_Favorite($User_ID, $Fighter_ID);
							}
						}
						$fighter = Fighter::Get_Fighter($Fighter_ID);
						Fighter::Display_Details($fighter, $User_ID);
					?>
					


</div><!-- End of content-->
</div><!-- End of wrapper-content-->

<?php include "includes/footer.php"?>
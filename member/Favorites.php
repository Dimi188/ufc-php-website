<?php include "includes/header.php"; ?>
<?php include "../src/Class_Sorting.php"?>
<?php include "../src/Class_Fighter.php"?>
<?php include "Session_Timeout.php"?>

<body>
<?php include "includes/menu.php"; ?>
		
<div id="wrapper-header">
<div id="header-UFC"><h1> </h1>
</div></div> <!-- End of wrapper-header-->

<div id="wrapper-content"><div id="wrapper-menu-page"></div>
<div id="content">
	
				<?php 
					if(!isset($_SESSION)){
						session_start();
					}
				    				
					if (!isset($_SESSION['USER_ID'])) {
						header("Location: ../Login.php");
						exit;
					}
                    
					$favorite_fighters = Fighter::Read_Favorite($_SESSION['USER_ID']);
					if(!empty($favorite_fighters)){
						Fighter::Display($favorite_fighters);
					}
					
					
					?>

</div><!-- End of content-->
</div><!-- End of wrapper-content-->

<?php include "includes/footer.php"?>

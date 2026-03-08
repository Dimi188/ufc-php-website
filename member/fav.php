<?php include "Session_Timeout.php"?>
<?php include "includes/header.php"?>
<?php include "../src/Class_Sorting.php"?>
<?php include "../src/Class_Fighter.php"?>

<body>
	<div id="page" align="center">
		<div id="content" style="width:800px">
			<?php include "includes/logo.php" ?>
			<?php include "includes/headerDiv.php" ?>
			<?php include "includes/menu.php"?>
			<div id="contenttext">
				<?php include "includes/title.php"?>
				<div class="bodytext" style="padding:12px;" align="justify">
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
				</div>
			</div>
			<?php //include "includes/footer.php"?>
		</div>
	</div>
	<?php include "includes/BoostrapJS.php"?>
</body>
</html>


<?php include "includes/header.php"; ?>
<?php include "src/Class_Fighter.php"; ?>

<body>
<?php include "includes/menu.php"; ?>
		
<div id="wrapper-header">
<div id="header-Fighters"><h1> </h1>
</div></div> <!-- End of wrapper-header-->

<div id="wrapper-content"><div id="wrapper-menu-page"></div>
<div id="content">
	<?php 
						
		if(isset($_GET['Fighter_ID']))
		{
			$Fighter_ID = $_GET['Fighter_ID'];
			$fighter = Fighter::Get_Fighter($Fighter_ID);
			Fighter::Display_Details($fighter);
		}
						
	?>


</div><!-- End of content-->
</div><!-- End of wrapper-content-->

<?php include "includes/footer.php"?>
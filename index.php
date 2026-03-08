<?php
if (!isset($_COOKIE['visited'])) {
    setcookie('visited', 'yes', time() + 3600 * 24 * 30);
    echo "<p>Welcome, !</p>";
} else {
    echo "<p>Welcome back!</p>";
}
?>
<?php include "includes/header.php"; ?>
<?php include "src/Class_Carousel.php"; ?>

<body>
<?php include "includes/menu.php"; ?>
		
<div id="wrapper-header">
<div id="header-UFC"><h1> </h1>
</div></div> <!-- End of wrapper-header-->

<div id="wrapper-content"><div id="wrapper-menu-page"></div>
<div id="content">
	
<?php 
	$array_images = array("Fighter1.jpg", "Fighter2.jpg", "Fighter3.jpg", "Fighter4.jpg");
	Carousel::Show($array_images);
?>

</div><!-- End of content-->
</div><!-- End of wrapper-content-->

<?php include "includes/footer.php"?>

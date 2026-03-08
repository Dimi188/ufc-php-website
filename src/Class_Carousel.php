<?php

class Carousel{		
	
	public static function Show($array){			
		echo '<div id="myCarousel" class="carousel slide" data-bs-ride= "carousel" >';
		//The indicators
		echo '<div class="carousel-indicators">';
		$count = count($array);
		for($x=0; $x<$count; $x++ ){
			if($x == 0){
				echo '<button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class = "active"></button>';
			}else{
				echo '<button type="button" data-bs-target="#myCarousel" data-bs-slide-to="'.$x.'"></button>';
			}
		}
		echo '</div>';
		// The slideshow 
		echo '<div class="carousel-inner">';
			
		for($x = 0; $x < $count; $x++ ){
			if($x == 0){
				echo '<div class="carousel-item active">';
			}else{
				echo '<div class = "carousel-item">';
			}
			echo '<img src= "images/Fighters/'.$array[$x].'" class ="d-block w-100" alt="">';
			echo '</div>';
		}
		echo '</div>';
		// Left and right controls 
		// Left and right controls/icons
	echo '<button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">';
    echo '<span class="carousel-control-prev-icon"></span>';
	echo '</button>';
	echo '<button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">';
    echo '<span class="carousel-control-next-icon"></span>';
	echo '</button>';
	echo '</div>';

	}
}












?>
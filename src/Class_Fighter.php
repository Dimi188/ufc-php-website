<?php 
include_once "Database.php";//
include "Class_Ratings.php";//
include "Class_Favorite.php";//change 

class Fighter{
	
	private static $database;
	
	private $Fighter_ID;
	private $First_Name;
	private $Last_Name;
	private $Age;
	private $Weight_Class;
	private $Weight;
	private $Record;
	private $Image;
	
	function __construct($first_Name, $last_Name, $age, $weight_Class, 
						$weight, $record, $image, $fighter_ID = null){
							
        $this->Fighter_ID= $fighter_ID;
        $this->First_Name= $first_Name;
		$this->Last_Name = $last_Name;
		$this->Age = $age;
		$this->Weight_Class = $weight_Class;
		$this->Weight= $weight;
		$this->Record = $record;
		$this->Image = $image;
	}
	private static function Initialize_Database(){
			
		if(!isset(self::$database)){
			self::$database = new Database_PDO('ufc_db');
		}
	}
	public function Save(){
			
		try{
			$query  = "INSERT INTO Fighters(First_Name, Last_Name, Age, Weight_Class, Weight, Record, Image) ";
			$query .=" VALUES(?,?,?,?,?,?,?)";
			
			self::Initialize_Database();
			$connection = self::$database->Get_Connection();
			$stmt = $connection->prepare($query);
			
			$stmt->bindParam(1, $this->First_Name);
			$stmt->bindParam(2, $this->Last_Namel);
			$stmt->bindParam(3, $this->Age);
			$stmt->bindParam(4, $this->Weight_Class);
			$stmt->bindParam(5, $this->Weight);
			$stmt->bindParam(6, $this->Record);
			$stmt->bindParam(7, $this->Image);
			
			$stmt->execute();
			return $connection->lastInsertId();
			
		}catch(PDOException $exception){
			echo "Query Failed: ".$exception->getMessage();
		}
	} 
	//---------------------------------------------------------
	public static function Get_Fighter($fighter_id)
	{	
		$query = "SELECT * FROM Fighters WHERE Fighter_ID = ?";
			
		try{
			self::Initialize_Database();
			$connection = self::$database->Get_Connection();
			$stmt = $connection->prepare($query);
			$stmt->bindParam(1,$fighter_id); 
			$stmt->execute();
			$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
			
			
			return $result[0];
			
		}catch(PDOException $exception){
			echo "Query Failed: ".$exception->getMessage();
		}
	}
	//----------------------------------------------------------
	public static function Read_Favorite($user_id){
		try{
			$query  = "SELECT * FROM Favorite , Fighters";
			$query .=" WHERE Favorite.Fighter_ID = Fighters.Fighter_ID AND Favorite.User_ID = ? ";
			self::Initialize_Database();
			$connection = self::$database->Get_Connection();
			$stmt = $connection->prepare($query);
			$stmt->bindParam(1, $user_id);
			$stmt->execute();
			$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
			
			return $result;
			
		}catch(PDOException $exception){
			echo "Query Failed: ".$exception->getMessage();
		}
	}
	//----------------------------------------------------------
	public static function Read_All()
	{	
		$query = "SELECT * FROM Fighters Order by Weight";	
		
		try{
			self::Initialize_Database();
			$connection = self::$database->Get_Connection();
			$stmt = $connection->prepare($query);
			$stmt->execute();
			$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
			
			//print_r($result);
			
			return $result;			
		}catch(PDOException $exception){
			echo "Query Failed: ".$exception->getMessage();
		}
	}
	//----------------------------------------------------------
	//Display Cars using Boostrap
	public static function Display($array){
		foreach($array as $key => $value)
		{
			echo '<div class="card mb-3 mt-3" style="width:500px">';
			echo '<div class="card-body">';
			echo '<div class="row">';
			//image
			echo '<div class="col-md-5">';
			echo '<img src="./images/fighters/'.$value["Image"]." \" height = 'auto' width = '180px' >";
			echo '</div>';//End of Column1
			//details
			echo '<div class="col-md-7">';
			
			echo "<font color = #CC0000><h6>";
			echo $value["First_Name"]." ".$value["Last_Name"]." , ".$value["Age"]." years old.";
			echo "</font></h6>";
			echo "<h6>Record: ".$value["Record"]."</h6>";
			echo "<h6>Weight: ".$value["Weight"]." Kg </h6>";
			echo "<h6>Weight-Class: ".$value["Weight_Class"]." </h6>";
			//$rating = Ratings::Get_AVG_Rating($value["ID"]);
			//Ratings::Display_Stars($rating );
			echo "<br>";
			echo "<a href='details.php?Fighter_ID=".$value["Fighter_ID"]."'>View more details >>> </a>";
			
			echo '</div>';//End of Column2
			echo '</div>';//End of Row
			echo '</div>';//End of Card-Body
			echo '</div>';//End of Card
		}
		
	}
	//--------------------------------------------------------
	public static function  Display_Details($row, $user_id = null)
	{
			echo '<div class="card mb-3 mt-3" style="width:500px">';
			echo '<div class="card-body">';
			echo '<div class="row">';
			//Car image
			echo '<div class="col-md-5">';
			echo '<img src="./images/fighters/'.$row["Image"]." \" height = 'auto' width = '180px' >";
			echo '</div>';//End of Column1
			//Car details
			echo '<div class="col-md-5">';
			
			echo "<h6><font color = #CC0000>Name:</font>".$row["First_Name"]." ".$row["Last_Name"]."</h6>";
			echo "<h6><font color = #CC0000>Age:</font>".$row["Age"]."</h6>";
			echo "<h6><font color = #CC0000>Record:</font>".$row["Record"]."</h6>";
			echo "<h6><font color = #CC0000>Weight:</font>".$row["Weight"]."</h6>";
			echo "<h6><font color = #CC0000>Weight-Class:</font>".$row["Weight_Class"]."</h6>";
			
			echo '</div>';//End of Column2
			
			echo '<div class="col-md-2">';
			if(!empty($user_id)){
				$isFavorite = Favorites::Is_Favorite($user_id, $row["Fighter_ID"]);
				Favorites::Display_Form($isFavorite);
			}
			echo '</div>';//End of Column3
			echo '</div>';//End of Row
			//Car details
			echo '</div>';//End of Card-Body
			
			echo '<div class="card-footer">';
			echo '<div class="row">';
			
			echo '<div class="col-md-4">';//Column 1: AVG rating
				echo "<font color = #CC0000><h6>Rating</h6></font>";
				$rating = Ratings::Get_AVG_Rating($row["Fighter_ID"]);
				Ratings::Display_Stars($rating );	
			echo '</div>';//End of Column 1
			
			echo '<div class="col-md-8">';//Column 2: Form of rating
			if(!empty($user_id)){
				$user_rating = Ratings::Get_Rating($row["Fighter_ID"], $user_id);
				echo "<font color = #CC0000><h6>";
				echo empty($user_rating) ? "Enter Rating:" : "Your Rating:";
				echo "</h6></font>";
				Ratings::Display_Form($user_rating);
			}
			echo '</div>';//End of Column 2
		
			
			
			echo '</div>';//End of Row
			echo '</div>';//End of Card-Footer
			echo '</div>';//End of Card
	}
} //End of Class
<?php 
class Favorites{
	
	private static  $database;
	
	private static function Initialize_Database(){
			
		if(!isset(self::$database)){
			self::$database = new Database_PDO('ufc_db');
		}
	}
	
	public static function Is_Favorite($User_ID, $Fighter_ID)
	{
		try{
			$query = "SELECT COUNT(*) FROM Favorite WHERE User_ID = ? AND Fighter_ID = ?";
			
			self::Initialize_Database();
			$connection = self::$database->Get_Connection();
			$statement = $connection->prepare($query);
			$statement->bindParam(1, $User_ID);
			$statement->bindParam(2, $Fighter_ID);
			$statement->execute();
			
			$result = $statement->fetch(PDO::FETCH_ASSOC);
			
			return !empty($result['COUNT(*)']);
			
		}catch(PDOException $e){
			echo "Query Failed: ".$e->getMessage();
		}	
	}
	public static function ADD_Favorite($User_ID, $Fighter_ID)
	{
		try{
			$query = "INSERT INTO Favorite VALUES (?,?)";
			
			self::Initialize_Database();
			$connection = self::$database->Get_Connection();
			$statement = $connection->prepare($query);
			$statement->bindParam(1, $User_ID);
			$statement->bindParam(2, $Fighter_ID);
			$statement->execute();
			
		}catch(PDOException $e){
			echo "Query Failed: ".$e->getMessage();
		}	
	}
	public static function DELETE_Favorite($User_ID, $Fighter_ID)
	{
		try{
			$query = "DELETE FROM Favorite WHERE User_ID = ? AND Fighter_ID = ?";
			
			self::Initialize_Database();
			$connection = self::$database->Get_Connection();
			$statement = $connection->prepare($query);
			$statement->bindParam(1, $User_ID);
			$statement->bindParam(2, $Fighter_ID);
			$statement->execute();
			
		}catch(PDOException $e){
			echo "Query Failed: ".$e->getMessage();
		}	
	}
	public static function Display_Form($isFavorite){
		echo '<form action="#" method="post">';
		
		echo '<div class="pretty p-icon p-toggle p-plain" style="font-size:16px;color:red;">';
		
		echo '<input type="hidden" name="FavoriteForm" />';
		echo '<input type="checkbox" name="Checkbox"';
		echo ($isFavorite)? "checked" : "";
		echo ' onchange="this.form.submit();" />';
		
		echo '<div class="state p-off">'; 
		echo '<i class="icon fa fa-heart-o" ></i>'; //Empty Heart 
		echo '<label>Add</label>'; 
		echo '</div>';	
		echo '<div class="state p-on p-danger-o">';
		echo '<i class="icon fa fa-heart"></i>'; //Full Heart 
		echo '<label>Remove</label>';
		echo '</div>'; 
		echo '</div>'; 
		
		echo '</form>';
	}
}
?>
 
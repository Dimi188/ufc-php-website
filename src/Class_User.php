<?php 
include_once "Database.php";

class User{
	private static $database;
	private $User_ID;
	private $Email;
	private $Username;
	private $Password;
	private $Salt;

	
	function __construct($email, $username, $password, $salt = null, $user_ID = null)
	{
		$this->User_ID = $user_ID;
		$this->Email = $email;
		$this->Username = $username;
		$this->Password = $password;
		$this->Salt = $salt;
	
	}
	public static function Create_Salt($password){
		$chars = MD5($password);
		$random_chars = Substr($chars, 0, 22);
		
		//Blowfish hashing with a salt as follows: "$2a$", "$2x$" or "$2y$"
		$array = array("$2a$", "$2x$", "$2y$");
		$index = rand(0,2);
		$hash  = $array[$index];
		
		$salt = $hash."05$".$random_chars."$";
		
		return $salt;
	}
	public function Save(){
		try{
			$query  = "INSERT INTO User(Email, Username, Password, Salt)";
			$query .= " VALUES(?,?,?,?)";
			
			$salt = self::Create_Salt($this->Password);
			$encrypted_Password = crypt($this->Password, $salt);
			
			echo "Encrypted: ".$encrypted_Password."<br>";
			
			self::Initialize_Database();
			$connection = self::$database->Get_Connection();
			$stmt = $connection->prepare($query);
			$stmt->bindParam(1, $this->Email);
			$stmt->bindParam(2, $this->Username);
			$stmt->bindParam(3, $encrypted_Password);
			$stmt->bindParam(4, $salt);
		
			
			$stmt->execute();
			return  $connection->lastInsertId();
			
		}catch(PDOException $exception){
			echo "Query Failed: ".$exception->getMessage();
		}
	}
	private static function Initialize_Database(){
			
		if(!isset(self::$database)){
			self::$database = new Database_PDO('ufc_db');
		}
	}
	// Return True if the $email already exists in DB, FALSE if it's not found
	//$column should be Username or Email
	public static function Contains($column, $value)
	{
		try{
			$query = "SELECT User_ID FROM User ";
			$query .= " WHERE $column = '$value' ";
			
			self::Initialize_Database();
			$connection = self::$database->Get_Connection();
			
			$stmt = $connection->prepare($query);
			$stmt->execute();
			
			$obj = $stmt->fetch(PDO::FETCH_OBJ);
			
			return !(empty($obj->User_ID));//Return True, if User_ID is Found
			
		}catch(PDOException $exception){
			echo "Query Failed: ".$exception->getMessage();
		}
	}
	public static function Get_VALUE($column , $username)
	{
		try{
			$query = "SELECT * FROM User WHERE Username = ?";
						
			self::Initialize_Database();
			$connection = self::$database->Get_Connection();
			$stmt = $connection->prepare($query);
			$stmt->bindParam(1, $username);
			$stmt->execute();
			$row = $stmt->fetch(PDO::FETCH_ASSOC);
			return $row[$column];
			
		}catch(PDOException $exception){
			echo "Query Failed: ".$exception->getMessage();
		}
	}
	public static function Get_Salt($username){
		try{
			$query = "SELECT * FROM User WHERE Username = ?";
						
			self::Initialize_Database();
			$connection = self::$database->Get_Connection();
			$stmt = $connection->prepare($query);
			$stmt->bindParam(1, $username);
			$stmt->execute();
			$obj = $stmt->fetch(PDO::FETCH_OBJ);
			
			return $obj->Salt;
			
		}catch(PDOException $exception){
			echo "Query Failed: ".$exception->getMessage();
		}
	}
	public static function Login($username, $password)
	{
		try{
			$query = "SELECT * FROM User ";
			$query .= " WHERE Username = ? AND Password = ?";
			
			$salt = self::Get_Salt($username);
			$encrypted_Password = crypt($password, $salt);
			
			self::Initialize_Database();
			$connection = self::$database->Get_Connection();
			
			$stmt = $connection->prepare($query);
			$stmt->bindParam(1, $username);
			$stmt->bindParam(2, $encrypted_Password);
			$stmt->execute();
			
			$obj = $stmt->fetch(PDO::FETCH_OBJ);
			return !(empty($obj->User_ID));
			
		}catch(PDOException $exception){
			echo "Query Failed: ".$exception->getMessage();
		}
	}
}

?>
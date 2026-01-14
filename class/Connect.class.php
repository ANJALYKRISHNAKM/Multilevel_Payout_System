<?php
class Connection {
private function __construct()
	{
       
           
		$this->conn = null;
		$this->conn = new mysqli("localhost","root","","paysystem");
// Check connection
		if ($this->conn->connect_error) 
		{
			die("Connection failed: " . $conn->connect_error);
		} 
		
	}
	static public function connect()
      {
      	static $objDB;
       	if (!isset($objDB))
       	{
       		$objDB = new Connection();
       	}	
		return $objDB;
      }

}

?>

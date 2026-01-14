<?php
require_once("Connect.class.php");


class DBAccess				//Database reading & modification through this class
{

	function __construct()
	{
//  		$conn = new Connection();		// Connect to database

  		$this->DB = Connection::connect();
	}

public function DBbeginTrans()
	{ 
		
		global $trans_count;
		$trans_count=$trans_count+1;
		$this->DB->conn->autocommit(FALSE);
	}

	public function DBcommitTrans()
	{ 
		global $trans_count;
		if($trans_count==1)
		{
			$this->DB->conn->commit();
			$trans_count=0;
			//$this->DB->conn->close();
			
			
		}
		else
		{
			$trans_count=$trans_count-1;
		}
		
	}

	public function DBrollBackTrans()
	{
		//echo 'rollback trans';
		$this->DB->conn->rollback();
		
		
	}
   public function InsertData($sql)
	{
	
		$aryReturn = array();
		
		try 
			{ 
				
				if($this->DB->conn->query($sql)===true)	
				{
					$aryReturn['EOF'] = 0;
					 $aryReturn['insert_id'] = $this->DB->conn->insert_id;

					
				} 
				else 		
				{
					$aryReturn['EOF'] = 1;
				}
			
			
			} 
			catch (exception $e) 
			{
    		
				$aryReturn['EOF'] = 1;
				$aryReturn['err_msg'] = "Error in InsertData";
				$this->DB->$conn->close();
				return $aryReturn;
			}
			
			return $aryReturn;
	}
	public function UpdateData($sql)
	{
	
		$aryReturn = array();
		
		try 
			{ 
				
				$sql=$this->escape_string($sql); print_r($sql);
			 
				if($this->DB->conn->query($sql)===true)	
				{   
					$aryReturn['EOF'] = 0;
				} 
				else 		
				{   
					$aryReturn['EOF'] = 1;
				}
			
			
			} 
			catch (exception $e) 
			{
    		
				$aryReturn['EOF'] = 1;
				$aryReturn['err_msg'] = "Error in UpdateData";
				//$this->DB->$conn->close();
				return $aryReturn;
			}
			
			return $aryReturn;
	}
	public function SelectData($sql)
	{
	
		$aryReturn = array();//print_r($aryReturn);
		
		try 
			{
				$result=$this->DB->conn->query($sql);
				
				while($row=$result->fetch_assoc())
				{
					
					$aryReturn[]=$row;
					
					
				}
			
			}
			catch (exception $e) 
			{
				$aryReturn['EOF'] = 1;
				$aryReturn['err_msg'] = "Error in Select Data";
				//$this->DB->$conn->close();
				return $aryReturn;
			}
			
			return $aryReturn;
	}
function escape_string($param) 
{
    if(is_array($param))
        return array_map(__METHOD__, $param);

    if(!empty($param) && is_string($param)) {
        return str_replace(array('\\', "\0", "\n", "\r", "'", '"', "\x1a"), array('\\\\', '\\0', '\\n', '\\r', "\\'", '\\"', '\\Z'), $param);
    }

    return $param;
}
}
?>

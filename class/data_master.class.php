<?php

include_once("DBAccess.class.php");


class Dm
{
	private $DmId;
	private $DmType;
	private $DmDate;
	private $DmStatus;
	private $CommitteeId;
	private $UserId;
	
//SET ***************************************************************************
	public function SetDmId($dmid)
	{
		$this->DmId = $dmid;
	}
	public function  SetDmType($dmtype)
	{
		$this->DmType = $dmtype;
	}
	public function SetDmDate($dmdate)
	{
		$this->DmDate = $dmdate;
	}
	public function SetDmStatus($dmstatus)
	{
		$this->DmStatus = $dmstatus;
	}
	public function SetCommitteeId($value)
	{
		$this->Committee_id = $value;
	}
	public function SetUserId($value)
	{
		$this->UserId=$value;
	}
//GET ***************************************************************************
	public function GetDmId()
	{
		return $this->DmId;
	}
	public function GetDmType()
	{
		return $this->DmType;
	}
	public function GetDmDate()
	{
		return $this->DmDate;
	}
	public function GetDmStatus()
	{
		return $this->DmStatus;
	}
	public function GetUserId()
	{
		return $this->UserId;
	}
	function HierarchySave($con="")
    { 
	global $ttype;
	$odb= new DBAccess();
	$odb->DBbeginTrans();
	
	$name = $_POST['usr_name'];
	$email = $_POST['email'];
	$parent_id = !empty($_POST['parent_id']) ? $_POST['parent_id'] : null;
	$qry="INSERT INTO users (usrname,email, parent_id) VALUES ('".$name."', '".$email."','".$parent_id."')";// echo $qry;
	$rs=$odb->UpdateData($qry);
		if($rs['EOF'])
		{  
			$odb->DBrollbackTrans();
			$err['Error_code']=1;
			$err['Error_message']="Oops Something Went Wrong...";
			return $err;
		}

	$odb->DBcommitTrans();
	$err['Error_code']=0;
	$err['Error_message']="Success.";
	return $err;

}
	function GetUser()
	{
		$odb=new DBAccess();
		$qry= "SELECT user_id,id FROM `users`"; 
		echo $qry;
		$rs=$odb->SelectData($qry);
		return $rs;
	}
	function GetUserCount()
	{
		$qry="SELECT count(id) as `user_count` FROM `users`"; 
		$odb=New DBAccess();
  		$rs=$odb->SelectData($qry); //echo $qry;
  		return $rs;
	}
	function UserId_get($user_id)
	{
		$odb=New DBAccess();
		$qry="SELECT user_id,email FROM `users` WHERE user_id = '$user_id'";
		$rs=$odb->SelectData($qry);
		if($rs=="")
		{
			return 0;
		}
  		return $rs;
	}
	function GetUserCommision()
	{
			
		$odb=New DBAccess();
		
		$qry="SELECT if(a.ref_id=0,'Admin',d.user_id) as ref_id,a.user_id,a.name,a.email,a.type,
		ifnull(sum(b.amount),0) as `amount` ,ifnull(sum(c.amount),0) as commision FROM `users`
		 a LEFT JOIN sales_details b on b.user_id = a.id LEFT JOIN commision_details c on a.id =c.user_id 
		 LEFT join `users` d on d.user_id =a.ref_id GROUP BY a.user_id"; //echo $qry;
  		$rs=$odb->SelectData($qry);
  		return $rs;
	}
	function AddUser($user_id)
	{
		$odb=new DBAccess();
		$odb->DBbeginTrans();
		$name =$_POST['name'];
    	$email =$_POST['email'];
    	$ref_id =$_POST['parent_id'];
		$qry="SELECT user_id,email FROM `users` WHERE user_id = '$user_id'";
		$rs=$odb->SelectData($qry);
		if(count($rs))
		{
			$rs['Error_code']=1; 
			$rs['Error_message']="Already_exists..";
			return $rs;
		}
		unset($qry);
		unset($rs);
		$qry="INSERT INTO `users`(`id`, `name`,`email`, `user_id`, `ref_id`) VALUES
				 (NULL, '$name', '$email','$user_id','$ref_id')"; 
		$rs=$odb->InsertData($qry);//print_r($rs);
		if($rs['EOF'])
		{   
			$odb->DBrollbackTrans();
			$rs['Error_code']=1;
			$rs['Error_message']="Error1";
			return $rs;
		}
		$odb->DBcommitTrans();
		$rs['Error_code']=0;
		$rs['Error_message']="Success";
		return $rs;
	}	

	function SaveCommision()
	{
		
		$odb=new DBAccess();
		$odb->DBbeginTrans();
		$amount = validate($_POST['amount']) ?? 0;
        $user_id = validate($_POST['suserid']) ;
		$qry="SELECT id FROM `users` WHERE user_id = '$user_id'";
		$rs=$odb->SelectData($qry);
		if(count($rs)>0)
		{
			$ref_id=$rs[0]['id'];
			unset($rs);
			$qry1= "INSERT INTO `sales_details` (`sale_id`, `user_id`, `amount`, `created_date`) VALUES (NULL, '$ref_id', '$amount', NOW())";
        	$rs=$odb->InsertData($qry1);//print_r($rs);
			 $sale_id = $rs['insert_id']; 
			if($rs['EOF'])
			{   
				$odb->DBrollbackTrans();
				$rs['Error_code']=1;
				$rs['Error_message']="Error1";
				return $rs;
			}
			unset($qry);
			unset($rs);
			$qry="SELECT `percentage` FROM `payout_system`";
			$rs=$odb->SelectData($qry);
			if(count($rs)>0)
			{
				$percentage = $rs[0]['percentage'];
                $commision_amount = ($percentage/100)*$amount;
				unset($rs);
				unset($qry);
				$qry="SELECT ref_id,id FROM `users` WHERE id = $ref_id";
				$rs=$odb->SelectData($qry);
				if(count($rs)>0)
				{
					if($ref_id<>0)
					{
						$ref_id  = $aff_user_id = $rs[0]['ref_id'];
						$qry2="INSERT INTO `commision_details` (`id`, `user_id`, `sale_id`, `amount`)
								 VALUES (NULL, '$aff_user_id', '$sale_id', '$commision_amount')";
						$rs2=$odb->InsertData($qry2); //echo $qry2;// print_r($rs2);
						if($rs2['EOF'])
						{   
							$odb->DBrollbackTrans();
							$rs2['Error_code']=1;
							$rs2['Error_message']="Error1";
							return $rs2;
						}
						
					}
					if ($ref_id == 0)
					{
                        return;
                	}
				}
				$_SESSION['payout_success'] =1;
			}
		}
		$odb->DBcommitTrans();
		$rs['Error_code']=0;
		$rs['Error_message']="Success";
		return $rs;
	

	}

}


?>


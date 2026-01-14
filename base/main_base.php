<?php
include_once('class/data_master.class.php');
include_once('class/DBAccess.class.php');

function DupeCheck($session_id)
{ 
  //$session_id=$_POST['session_id'];
  $ou=new User();
  if($ou->CheckDupe($session_id)==false)
  {  //echo "kkkkk";
     session_start();
    session_destroy();
    unset($_POST);
    unset($_GET);
  }
}
function validatecheck()
{

	if (isset($_POST['login']))
	{       
		  
        if(md5($_POST['usr_name'])=="21232f297a57a5a743894a0e4a801fc3")
        { 
           
           if(md5($_POST['passwrd'])=="d4a34275db89815691c2244fae0fc5a6")
        	   { //echo "3";

            $_SESSION["loged"]=1;
            $_SESSION["usr_id"]=10001;
           
        		return true;
        	}
        	else
        	{ 
             echo"Invalid username or password!!!";
            $_SESSION["loged"]=0;
        		return false;
        	}
        }
        else
        {
             echo"Invalid username or password";
        	 return false;
         
        
         // $odm=New DM;
         // $result=$odm->UserLogin(); //echo "dddddddddd". print_r($result);
         // if(count($result)==0)
         // {  //echo "4";
         //    $_SESSION["loged"]=0;
         //    return false;
         // } 
         // else
         // {  

         //    if(md5($_POST['username'])==$result[0]['user_name'])
         //    {  //echo "5";
         //       if(md5($_POST['password'])==$result[0]['password'])
         //         {   //echo "6";
         //             $_SESSION['user']=$result[0]['entity_name'];
         //             $_SESSION["loged"]=1;
         //             $_SESSION["usr_id"]=$result[0]['user_id'];
                   

         //             return true;
         //         } 
         //         else
         //         {   
         //             $_SESSION["loged"]=0;
         //             return false;
         //         }
         //    }
         //    else
         //    {
         //       $_SESSION["loged"]=0;
         //       return false;
         //    }
          }


        }
    }
        
  
 

function SaveHierarchy()
{
   $odm=new Dm();
   $rs=$odm->HierarchySave();
   return $rs;
}

function User()
{
  $odm=new Dm();
  $rs=$odm->GetUser(); print_r($rs);
  return $rs; 
}

function validate($data) 
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
   
function Get_UserId($user_id)
{ 
  $odm=new Dm();
  $rs=$odm->UserId_get($user_id); print_r($rs);
  return $rs; 
 
}
function GetUsrCommision() 
{
  $odm=new Dm();
  $rs=$odm->GetUserCommision(); //print_r($rs);
  return $rs; 

} 
function Get_UserCount()
{
  $odm=new Dm();
  $rs=$odm->GetUserCount();
  return $rs;
 
}
function SaveUser($user_id) 
{
  $odm=new Dm();
  $rs=$odm->AddUser($user_id); //print_r($rs);
  return $rs; 
} 
function Save_Commision() 
{
  $odm=new Dm();
  $rs=$odm->SaveCommision(); //print_r($rs);
  return $rs; 
} 

?>
   
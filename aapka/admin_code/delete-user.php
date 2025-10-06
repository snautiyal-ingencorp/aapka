<?php
include_once('includes/crud.php');
$db = new Database();
$db->connect();
	
	if (isset($_GET['id'])) {
		$ID = $db->escapeString($_GET['id']);
	} else {
		// $ID = "";
		return false;
		exit(0);
	}
	$data = array();
	
	$sql="SELECT * FROM users WHERE id='$ID'";
    $db->sql($sql);
    $res=$db->getResult();
    
    $mobile=$res[0]['mobile'];

	$sql_query = "DELETE  FROM users WHERE id =" . $ID;
	$db->sql($sql_query);
	$res = $db->getResult();
	
	$sql="SELECT * FROM health_cards WHERE mobile='$mobile'";
    $db->sql($sql);
    $res=$db->getResult();
    
    $parentId=$res[0]['id'];
	
	$sql_query = "DELETE  FROM health_cards WHERE mobile =" . $mobile." OR parent_id=$parentId";
	$db->sql($sql_query);
	$res = $db->getResult();
	
	header("location:users.php");
?>

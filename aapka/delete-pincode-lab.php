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

	$sql_query = "DELETE  FROM deliver_pincodes_lab WHERE id =" . $ID;
	$db->sql($sql_query);
	$res = $db->getResult();
	header("location:labpincodes.php");
?>

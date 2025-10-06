<?php
include_once('../includes/crud.php');
$db = new Database();
$db->connect();
	
	if (isset($_GET['id'])) {
		$ID = $db->escapeString($_GET['id']);
	} else {
		// $ID = "";
		return false;
		exit(0);
	}
	
	if (isset($_GET['pid'])) {
		$pid = $db->escapeString($_GET['pid']);
	} else {
		// $ID = "";
		return false;
		exit(0);
	}
	
	$data = array();

	$sql_query = "DELETE  FROM hospital_package_timeslots WHERE id =" . $ID;
	$db->sql($sql_query);
	$res = $db->getResult();
	header("location:hospital-package-timeslots.php?pid=$pid");
?>

<?php
//session_save_path("../temp");
	session_start();	
	unset($_SESSION['hospital_name']);
	unset($_SESSION['hospital_id']);
	//unset($_SESSION['timeout']);
	header("location:index.php");
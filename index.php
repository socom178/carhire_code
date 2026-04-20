<?php
	session_start();
	include 'controller.php';
	if(!isset($_SESSION['user_id'])){
		login();
	}
	if(isset($_GET['controller'])){
		$_GET['controller']();
	}else{
		car();
	}
?>
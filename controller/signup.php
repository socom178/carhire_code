<?php 
	function signup(){
		$db=new PDO('mysql:host=localhost;dbname=carhire','root','');
		if(isset($_POST['btn'])){
			if($_POST['pwd']==$_POST['cpwd']){
				$db->query('INSERT INTO member (member_name,member_phone,member_mail,member_pwd,member_sta,member_ifu,member_rc) VALUES("'.$_POST['name'].'","'.$_POST['phone'].'","'.$_POST['mail'].'","'.$_POST['pwd'].'","'.$_POST['sta'].'","'.$_POST['ifu'].'","'.$_POST['RC'].'")');
				echo password_hash($_POST['pwd'],PASSWORD_DEFAULT);
			}else{
				echo 'mot de passe incorrect';
			}
		}
	}
	require './view/signup.html';
?>

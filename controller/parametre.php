<?php
	function parametre(){
		$db = new PDO('mysql:host=127.0.0.1;dbname=carhire','root','');
		$id=""; $libelle="";
		if(isset($_POST['btn']) && $_POST['btn']=='ajouter'){
			$db->query('INSERT INTO '.$_POST['parametre'].'('.$_POST['parametre'].'_lib) VALUES("'.$_POST['libelle'].'")');
		}
		if(isset($_GET['task']) && $_GET['task']=='supp'){
			$db->query('DELETE FROM '.$_GET['table'].' WHERE '.$_GET['table'].'_id="'.$_GET['id'].'"');
		}
		$pam=array('marque', 'moteur', 'carburation');
		require './view/parametre.html';
	}
?>

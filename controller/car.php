<?php
	function car(){
		if(isset($_POST['btn']) && $_POST['btn'] == 'Ajouter'){	
			$table='car'; $field='car_chassis,car_climatisation,car_annee,moteur_id,carburation_id,marque_id'; $values='"'.$_POST['chassis'].'", "'.$_POST['clim'].'", "'.$_POST['annee'].'", "'.$_POST['moteur'].'", "'.$_POST['carbur'].'", "'.$_POST['marque'].'"';
			insert($table, $field, $values);
		}elseif(isset($_POST['btn']) && $_POST['btn'] == 'Modifier'){
			$db->query('UPDATE car SET car_chassis="'.$_POST['car_chassis'].'", car_climatisation="'.$_POST['car_climatisation'].'", car_annee="'.$_POST['car_annee'].'", moteur_lib="'.$_POST['moteur_lib'].'", carburation_lib="'.$_POST['carburation_lib'].'", marque_lib="'.$_POST['marque_lib'].'", car_etat="'.$_POST['car_etat'].'" WHERE car_chassis="'.$_POST['car_chassis'].'"');
		}
	
		if(isset($_GET['task']) && $_GET['task'] == 'supp'){
			$table='car'; $condition='car_chassis="'.$_GET['car_chassis'].'"';
			delete($table, $condition);	
		}elseif(isset($_GET['task']) && $_GET['task']=='modif'){
			$tab=explode(';', $_GET['data']);
		}
		$field='*'; $table1='car,marque,moteur,carburation WHERE marque.marque_id=car.marque_id and moteur.moteur_id=car.moteur_id and carburation.carburation_id=car.carburation_id';
		
		$table='carburation'; $field='*'; $rq3=read($table, $field);
 		$table='moteur'; $field='*'; $rq2=read($table, $field);
		$table='marque'; $field='*'; $rq1=read($table, $field);
		$req=read($table1, $field);
		require './view/car.html';
	}
?>

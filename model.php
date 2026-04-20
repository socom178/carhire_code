<?php
	function db_access(){
		$db= new PDO('mysql:host=127.0.0.1;dbname=carhire','root','');
		return $db;
	}
	function read($table, $field){
		$db=db_access();
		$req=$db->query('SELECT '.$field.' FROM '.$table.'');
		return $req;
	}
	function insert($table, $field, $values){
		$db=db_access();
		$db->query('INSERT INTO '.$table.'('.$field.') VALUES('.$values.')');	
	}
	function delete($table, $condition){
		$db=db_access();
		$db->query('DELETE from '.$table.' WHERE '.$condition.');
	}
?>
<?php
	function login(){
		?>
		<div id="shadow"></div>
		<div id="box">
			<form method="POST" action="">
    				<h2>Connexion</h2>
    				<input type="tel" placeholder="Téléphone" name="phone"><br/>
    				<input type="password" placeholder="Mot de passe" name="pwd"><br/>
    				<input type="submit" value="Connexion" name="btn"/>
			</form>
		</div>
		<?php
	}
?>
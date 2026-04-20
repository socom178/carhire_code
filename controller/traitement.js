document.getElementById('form').addEventListener('submit', function(e) {
	e.preventDefault();

	const data = {
		user: document.getElementById('telephone').value,
		pass: document.getElementById('password').value
	};

    	// Envoi de la requête AJAX
    	fetch('login.php', {
        	method: 'POST',
        	headers: { 'Content-Type': 'application/json' },
        	body: JSON.stringify(data)
    	})
    	.then(response => response.json())
    	.then(result => {
        	const msgDiv = document.getElementById('message');
        	if (result.success) {
            		msgDiv.style.color = "green";
            		msgDiv.innerText = "Connexion réussie ! Redirection...";
            		window.location.href = "dashboard.php"; // Redirection manuelle
        	} else {
            		msgDiv.style.color = "red";
            		msgDiv.innerText = result.error; // Affiche l'erreur du serveur
        	}
    	})
    	.catch(error => console.error('Erreur:', error));
});
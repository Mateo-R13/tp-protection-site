<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" type="text/css" href="styles.css">
	<title>Nouveau Compte</title>
</head>

<body>
	<?php
	$connect = new PDO('mysql:host=localhost;dbname=lesupercoin_vulnerable', 'root', '');


	if (!empty($_POST)) {
		$nom = trim($_POST['nom']);
		$prenom = trim($_POST['prenom']);
		$compte = rand(100000000, 999999999);
		$solde = 0;
		$login = trim($_POST['login']);
		$mdp = trim($_POST['mdp']);

		// Requête préparée pour éviter l'injection SQL
		$sql = 'INSERT INTO users VALUES (NULL, :login, :mdp, :nom, :prenom, :compte, :solde)';
		$stmt = $connect->prepare($sql);
		$result = $stmt->execute([
			'login' => $login,
			'mdp' => $mdp,
			'nom' => $nom,
			'prenom' => $prenom,
			'compte' => $compte,
			'solde' => $solde
		]);

		if (!$result) {
			echo 'échec de l\'insertion';
		} else {
			echo 'Utilisateur ajouté';
		}
	}



	?>
	<h1>Créer un compte</h1>
	<form method="post" action="nouveauCompte.php">
		<p>
			<label for "nom">Nom :</label>
			<input type="text" name="nom" id="nom" size="30" maxlength="40" placeholder="Votre nom de famille" required="true" />
		</p>
		<p>
			<label for "prenom">Prénom :</label>
			<input type="text" name="prenom" id="prenom" size="30" maxlength="40" placeholder="Votre prénom" required="true" />
		</p>
		</p>
		<p>
			<label for "login">Login :</label>
			<input type="text" name="login" id="login" size="30" maxlength="40" placeholder="Votre login" required="true" />
		</p>
		<p>
			<label for "mdp">Mot de passe :</label>
			<input type="text" name="mdp" id="mdp" size="30" maxlength="40" placeholder="Votre mot de passe" required="true" />
		</p>
		</p>
		<p>
			<input type="reset" value="Effacer tout"><input type="submit" value="Envoyer">
		</p>
	</form>
	<?php
	include 'menu.php';
	?>
</body>

</html>
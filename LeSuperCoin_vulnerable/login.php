<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html>

<head>
	<meta http-equiv="Content-Type" content="text/html" ; charset="utf-8" />
	<link rel="stylesheet" type="text/css" href="styles.css">
	<title>Login</title>

</head>

<body>

	<?php
	// var_dump($_POST);


	if (!empty($_POST)) {
		if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            echo '<p>Jeton CSRF invalide. Veuillez réessayer.</p>';
        } else {
            $login = $_POST['login'];
            $mdp = $_POST['mdp'];
		}
		$connect = new PDO('mysql:host=localhost;dbname=lesupercoin_vulnerable', 'root', '');

		$result = $connect->query('SELECT * FROM users WHERE username = \'' . $login . '\' AND password = \'' . $mdp . '\'');
		$ligne = $result->fetch();

		if (!$ligne) {
			echo 'Nom ou mot de passe incorrect';
		} else {
			header("refresh:1; url=page_utilisateur.php");
		}
	}
	?>



	<h1>Connexion à votre compte</h1>
	<form method="post" action="welcome.php">

		<label for "login">Login :</label>
		<input type="text" name="login" id="login" size="30" maxlength="40" placeholder="Votre nom d'utilisateur" required="true" />

		<label for "mdp">Mot de passe :</label>
		<input type="text" name="mdp" id="mdp" size="30" maxlength="40" placeholder="Votre mot de passe" required="true" /></p>

		<input type="reset" value="Effacer tout"><input type="submit" value="Envoyer">

	</form>

</body>

</html>
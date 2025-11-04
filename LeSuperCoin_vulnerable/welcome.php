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
		$login = $_POST['login'];
		$mdp = $_POST['mdp'];

		$connect = new PDO('mysql:host=localhost;dbname=lesupercoin_vulnerable', 'root', '');
		
		$sql = 'SELECT * FROM users WHERE username = :login';
		$result = $connect->prepare($sql);
		$result->execute([
			'login' => $login,
		]);
		$ligne = $result->fetch();
		if (!$ligne) {
			echo '<p>Nom ou mot de passe incorrect</p>';
			echo '<a href="login.php">Retour à la page de login"</a>';
		} else {
	?>
			<h1>Bienvenue <?= $ligne['prenomClient'] ?></h1>
			<p>
		<?php
			echo '<p>Votre numéro de compte : ' . $ligne['numCompte'] . '</p>';
			echo '<p>Vous avez ' . $ligne['solde'] . ' euros sur votre compte.</p>';
		}
	}
		?>
			</p>

			<?php
			include 'menu.php';
			?>

</body>

</html>
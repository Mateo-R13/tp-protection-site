<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="styles.css">
    <title>Votre commentaire</title>
</head>

<body>
    <?php

    $connect = new PDO('mysql:host=localhost;dbname=lesupercoin_vulnerable', 'root', '');
    $sql = "INSERT INTO comments VALUES('', :nom, :comment)";

    if (!empty($_POST)) {
        $nom = $_POST['nom'];
        $commentaire = $_POST['comment'];

        // Utilisation d'une requête préparée pour éviter l'injection SQL
        $stmt = $connect->prepare($sql);
        $result = $stmt->execute([
            'nom' => $nom,
            'comment' => $commentaire
        ]);

        if (!$result) {
            echo 'échec du post';
        } else {
            echo 'Commentaire ajouté';
        }
    }
    ?>

    <h1>Entrez un commentaire sur le site</h1>

    <form method="post" action="commentaire.php">
        <p>
            <label for="nom">Nom : </label>
            <input type="text" id="name" name="nom" placeholder="Votre nom">
        </p>
        <p>
            <label for="comment">Commentaire:</label>

            <textarea id="comment" name="comment" rows="5" cols="100">
                Entrez ici votre commentaire.
            </textarea>
        </p>
        <p>
            <input type="submit">
            <input type="reset">
        </p>

    </form>
    <?php
    include 'menu.php';
    ?>

</body>

</html>
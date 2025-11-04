<?php
<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html" ; charset="utf-8" />
    <link rel="stylesheet" type="text/css" href="styles.css">
    <title>Article</title>
</head>

<body>

    <?php
    // Récup de l'ID
    if (isset($_GET['id']) && $_GET['id'] !== '') {
        $articleid = (int) $_GET['id']; // cast simple
        if ($articleid <= 0) {
            echo 'ID invalide.';
            exit;
        }
    } else {
        echo 'ID manquant.';
        exit;
    }

    // Connexion PDO
    $connect = new PDO('mysql:host=localhost;dbname=lesupercoin_vulnerable;charset=utf8', 'root', '');

    // Requête préparée
    $stmt = $connect->prepare('SELECT * FROM articles WHERE id = :id');
    $stmt->execute(['id' => $articleid]);
    $ligne = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$ligne) {
        echo 'Aucun article trouvé.';
    } else {
    ?>

        <h1>Article sélectionné</h1>

        <p>
            Id : <em><?= htmlspecialchars($ligne['id'], ENT_QUOTES, 'UTF-8') ?></em><br>
            Nom de l'article : <em><?= htmlspecialchars($ligne['articleName'], ENT_QUOTES, 'UTF-8') ?></em><br>
            Description de l'article : <em><?= htmlspecialchars($ligne['articleDescription'], ENT_QUOTES, 'UTF-8') ?></em>
        </p>

    <?php
    }
    ?>

    <?php include 'menu.php'; ?>

</body>

</html>
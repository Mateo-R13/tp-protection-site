<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html" ; charset="utf-8" />
    <link rel="stylesheet" type="text/css" href="styles.css">
    <title>Liste des articles</title>
</head>

<body>

    <?php
    

    if (!empty($_POST)) {
        // cast simple pour s'assurer que l'ID est un entier
        $articleid = (int) $_POST['id'];
        header("Location: page_article.php?id=" . $articleid);
        die();
    }

    $connect = new PDO('mysql:host=localhost;dbname=lesupercoin_vulnerable', 'root', '');

    $result = $connect->query('SELECT * FROM articles');
    $lignes = $result->fetchAll();

    if (!$lignes) {
        echo 'Aucun article trouvé.';
    } else {
    ?>

        <h1>Liste des articles</h1>
        <table>
            <tr>
                <th>Nom de l'Article</th>
                <th>Description</th>
                <th></th>
            </tr><?php
                    foreach ($lignes as $ligne) {
                    ?>

                <td><?= htmlspecialchars($ligne['articleName'], ENT_QUOTES, 'UTF-8') ?></td>
                <!-- <td><?= htmlspecialchars($ligne["articleDescription"], ENT_QUOTES, 'UTF-8') ?></td> -->
                <td>
                    <form method="post" action="liste_articles.php">
                        <input type="hidden" name="id" value="<?= (int) $ligne["id"] ?>">
                        <input type="submit" name="afficher" value="Afficher">
                    </form>
                </td>
                </tr>
            <?php
                    }
            ?>
        </table>

    <?php
    }
    ?>

    <?php
    include 'menu.php';
    ?>

</body>

</html>
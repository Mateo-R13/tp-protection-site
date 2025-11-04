<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="styles.css">
    <title>Liste des commentaires</title>
</head>

<body>
    <?php
    $connect = new PDO('mysql:host=localhost;dbname=lesupercoin_vulnerable', 'root', '');

    $getComments = $connect->query('SELECT * FROM comments');
    $comments = $getComments->fetchAll();
    ?>

    <h1>Liste des commentaires</H1>
    <table>
        <tr>
            <th>Nom du client</th>
            <th>Commentaire</th>
        </tr>

        <?php
        foreach ($comments as $comment) {
        ?>
            <tr>

                <td><?= $comment['name'] ?></td>
                <td><?= $comment['comment'] ?></td>
            </tr>
        <?php
        }
        ?>
    </table>

    <?php
    include 'menu.php';
    ?>
</body>

</html>
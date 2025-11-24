<?php 
session_start();
require_once('config.php');

$sql = 'SELECT `nom`,`prenom`,`id_contacts` FROM `contacts`';

$query = $pdo->prepare($sql);

$query->execute();

$result = $query->fetchAll(PDO::FETCH_ASSOC);
// var_dump($result) ma Verif
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Carnet d'Adresses</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <h1>Carnet d'Adresses</h1>

    <a href="ajouter.php">Ajouter un contact</a>

    <h2>Liste des contacts</h2>

    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
                foreach($result as $personne){
            ?>
                <td><?= $personne['nom'] ?></td>
                <td><?= $personne['prenom'] ?></td>
                <td><a href="detail.php?id=<?= $personne['id_contacts'] ?>">Details<a href="">Modifier</a> <a href="supprimer.php?id=<?= $personne['id_contacts'] ?>">Supprimer</a></td>
            </tr>
            <?php
                }
            ?>
        </tbody>
    </table>
</body>
</html>

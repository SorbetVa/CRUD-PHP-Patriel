<?php 
session_start();
require_once('config.php');

$id = $_GET['id'];

$sql = 'SELECT * FROM `contacts` WHERE `id_contacts` = :id;';
$query = $pdo->prepare($sql);

$query->execute(['id' => $id]);

$result = $query->fetchAll(PDO::FETCH_ASSOC);
?>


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
                <td><?= $personne['telephone'] ?></td>
                <td><?= $personne['email'] ?></td>
            </tr>
            <?php
                }
            ?>
<a href="index.php">Retour</a>
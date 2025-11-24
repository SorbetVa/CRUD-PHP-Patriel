<?php 
session_start();
require_once('config.php');

$id = $_GET['id'];

$sql = 'SELECT * FROM `contacts` WHERE `id_contacts` = :id;';
$query = $pdo->prepare($sql);

$query->execute(['id' => $id]);

$result = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Confirmer la suppression</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <h1>Confirmer la suppression du contact</h1>

    <p>Êtes-vous sûr de vouloir supprimer le contact suivant :</p>
    <?php
                foreach($result as $personne){
            ?>


    <p><strong>Nom :</strong> <?php echo $personne['nom']?></p>
    <p><strong>Prénom :</strong> <?php echo $personne['prenom']?></p>
    <form method="post">
        <input type="hidden" name="id_contact_supprimer" value="">Etes vous sur de voulouir supprimer id numéro<?php echo $id ?>
        <?php
                }
            ?>
        <a href="supprimer_traitement.php?id=<?= $id?>">Confirmer la suppression</a>
        <a href="index.php">Annuler et revenir à la liste</a>
    </form>

</body>
</html>
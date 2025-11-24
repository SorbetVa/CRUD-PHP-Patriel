<?php 
session_start();
require_once('config.php');

$id = $_GET['id'];
?>
<?php
    $sql = 'DELETE FROM `contacts` WHERE `id_contacts` = :id;';

    $query = $pdo->prepare($sql);

    $query->bindValue(':id', $id, PDO::PARAM_INT);

    $query->execute();

header("Location: index.php");

?>


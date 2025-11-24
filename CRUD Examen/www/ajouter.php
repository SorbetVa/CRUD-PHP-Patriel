<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un contact</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <h1>Ajouter un contact</h1>

    <a href="index.php">Retour à la liste</a>

    <form action="ajouter_traitement.php" method="post">
        <div class="form-group">
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" required>
        </div>
        <div class="form-group">
            <label for="prenom">Prénom :</label>
            <input type="text" id="prenom" name="prenom" required>
        </div>
        <div class="form-group">
            <label for="telephone">Téléphone :</label>
            <input type="text" id="telephone" name="telephone">
        </div>
        <div class="form-group">
            <label for="email">Email :</label>
            <input type="email" id="email" name="email">
        </div>
        <div class="form-group">
            <input type="submit" value="Ajouter le contact">
        </div>
    </form>

    </body>
</html>
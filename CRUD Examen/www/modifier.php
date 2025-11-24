<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un contact</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <h1>Modifier un contact</h1>

    <a href="index.php">Retour à la liste</a>

    <form action="modifier_traitement.php" method="post">
        <input type="hidden" name="id_contact" value="<?php // Echo id du contact à modifier ici ?>">

        <div class="form-group">
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" value="<?php // Echo nom du contact ici ?>" required>
        </div>
        <div class="form-group">
            <label for="prenom">Prénom :</label>
            <input type="text" id="prenom" name="prenom" value="<?php // Echo prenom du contact ici ?>" required>
        </div>
        <div class="form-group">
            <label for="telephone">Téléphone :</label>
            <input type="text" id="telephone" name="telephone" value="<?php // Echo telephone du contact ici ?>">
        </div>
        <div class="form-group">
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" value="<?php // Echo email du contact ici ?>">
        </div>
        <div class="form-group">
            <input type="submit" value="Modifier le contact">
        </div>
    </form>

    </body>
</html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Inscription</title>
</head>
<body>

<h2>Créer un compte</h2>

<?php if ($mode == "inscrit") { ?>
    <p>Compte créé avec succès !</p>
    <a href="connexion_c.php">Se connecter</a>

<?php } else { ?>
    <form action="" method="POST">
        <label>Prénom</label>
        <input type="text" name="prenom" required>

        <label>Nom</label>
        <input type="text" name="nom" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Mot de passe</label>
        <input type="password" name="mot_de_passe" required>

        <input type="submit" value="S'inscrire">
        <a href="connexion_c.php">Déjà un compte ?</a>
    </form>
<?php } ?>

</body>
</html>
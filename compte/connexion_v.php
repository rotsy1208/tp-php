<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Connexion</title>
</head>
<body>

<h2>Se connecter</h2>

<?php if ($mode == "connecte") { ?>
    <p>Bienvenue <strong><?php echo $_SESSION["user_nom"]; ?></strong> !</p>
    <a href="../index.php">Voir les films</a>

<?php } elseif ($mode == "erreur") { ?>
    <p style="color:red">Email ou mot de passe incorrect.</p>
    <a href="connexion_c.php">Réessayer</a>

<?php } else { ?>
    <form action="" method="POST">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Mot de passe</label>
        <input type="password" name="mot_de_passe" required>

        <input type="submit" value="Se connecter">
        <a href="inscription_c.php">Pas encore de compte ?</a>
    </form>
<?php } ?>

</body>
</html>
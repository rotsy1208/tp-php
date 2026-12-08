<html lang="fr">
<head>
    <meta charset="utf-8">
</head>
<body>

<?php if ($mode == "supprime") { ?>
    <p>Film supprimé avec succès !</p>
    <a href="../index.php">Retour à la liste</a>

<?php } else { ?>
    <h2>Supprimer un film</h2>
    <p>Voulez-vous vraiment supprimer <strong><?php echo $produit->nom_produit; ?></strong> ?</p>
    <form action="" method="POST">
        <input type="hidden" name="id" value="<?php echo $produit->id_produit; ?>">
        <input type="submit" name="confirmer" value="Oui, supprimer">
        <a href="../index.php">Annuler</a>
    </form>
<?php } ?>

</body>
</html>
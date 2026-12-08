<html lang="fr">
<head>
    <meta charset="utf-8">
</head>
<body>

<?php if ($mode == "modifie") { ?>
    <p>Film modifié avec succès !</p>
    <a href="../index.php">Retour à la liste</a>

<?php } else { ?>
    <h2>Modifier un film</h2>
    <form action="?id=<?php echo $produit->id_produit; ?>" method="POST">
        <label>Nom du film</label>
        <input type="text" name="nom_produit" value="<?php echo $produit->nom_produit; ?>">
        
        <label>Description</label>
        <textarea name="desc_produit"><?php echo $produit->desc_produit; ?></textarea>
        
        <label>Catégorie</label>
        <select name="fk_categ">
            <?php while($ligne = $categories->fetch()) { ?>
            <option value="<?php echo $ligne->id_categ; ?>"
                <?php if($ligne->id_categ == $produit->fk_categ) echo "selected"; ?>>
                <?php echo $ligne->nom_categ; ?>
            </option>
            <?php } ?>
        </select>

        <input type="submit" value="Enregistrer">
        <a href="../index.php">Annuler</a>
    </form>
<?php } ?>

</body>
</html>
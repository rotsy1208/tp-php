<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Mon panier</title>
</head>
<body>

<h2>Mon panier</h2>
<a href="../index.php">Retour à la liste</a>

<?php if (empty($films_panier)) { ?>
    <p>Votre panier est vide.</p>

<?php } else { ?>
    <table border="1">
        <tr>
            <th>Nom</th>
            <th>Description</th>
            <th>Action</th>
        </tr>
        <?php foreach ($films_panier as $film) { ?>
        <tr>
            <td><?php echo $film->nom_produit; ?></td>
            <td><?php echo $film->desc_produit; ?></td>
            <td>
                <a href="panier_c.php?retirer=<?php echo $film->id_produit; ?>">Retirer</a>
            </td>
        </tr>
        <?php } ?>
    </table>
<?php } ?>

</body>
</html>
<?php
include("cnx.php");

$sql = "SELECT p.id_produit, p.nom_produit, p.desc_produit, c.nom_categ 
        FROM produit p 
        JOIN categorie c ON p.fk_categ = c.id_categ";
$resultats = $connexion->query($sql);
$resultats->setFetchMode(PDO::FETCH_OBJ);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Ma vidéothèque</title>
</head>
<body>

<h1>Liste des films</h1>
<a href="produits/ajout_produits_c.php">Ajouter un film</a> | 
<a href="compte/connexion_c.php">Connexion</a> | 
<a href="panier/panier_c.php">Mon panier</a>
<table border="1">
    <tr>
        <th>Nom</th>
        <th>Description</th>
        <th>Catégorie</th>
        <th>Actions</th>
    </tr>
    <?php while($ligne = $resultats->fetch()) { ?>
    <tr>
        <td><?php echo $ligne->nom_produit; ?></td>
        <td><?php echo $ligne->desc_produit; ?></td>
        <td><?php echo $ligne->nom_categ; ?></td>
        <td>
            <a href="produits/modif_produit_c.php?id=<?php echo $ligne->id_produit; ?>">Modifier</a>
            <a href="produits/suppr_produit_c.php?id=<?php echo $ligne->id_produit; ?>">Supprimer</a>
            <a href="panier/panier_c.php?id=<?php echo $ligne->id_produit; ?>">Ajouter au panier</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
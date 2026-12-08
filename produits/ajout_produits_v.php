<html lang="fr" dir="ltr">
<head>
<meta charset="iso8891-1">
</head>
<body>
<?php
if ($mode=="ajout") 
{
	echo "Enregistrement effectué";
}
?>
<form action="" method="POST">
	<label for="nom_produit">Nom produit</label><input type="text" name="nom_produit" />
	<label for="desc_produit">Description</label>
	<textarea name="desc_produit"></textarea>
	<select name="fk_categ">
		<?php
		while( $ligne = $resultats->fetch() )
		{
			echo "<option value='".$ligne->id_categ."'>".$ligne->nom_categ."</option>";
		}			
		?>
	</select>
	<input type="submit" value="Ajouter">
</form>

</body>
</html>
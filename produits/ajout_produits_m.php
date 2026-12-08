<?php
//Connexion à la bdd
include ("../cnx.php");

//Test permettant de gérer l'affichage initial du formulaire
if (isset ($_POST["nom_produit"])) {
	$mode="ajout";
}
else
{
	$mode="initial";
}

// Recherche des produits dans la bdd
$sql="SELECT * FROM categorie";
$resultats=$connexion->query($sql);
$resultats->setFetchMode(PDO::FETCH_OBJ);
/*-------*/

if ($mode=="ajout") {
	//$sql_insert_prod="insert into produit (nom_produit,desc_produit, fk_categ)
	//values ('".$_POST["nom_produit"]."','".$_POST["desc_produit"]."',".$_POST["fk_categ"].");";
	
	$sql_insert_prod="insert into produit (nom_produit,desc_produit, fk_categ)
	values (:nom_produit,:desc_produit,:fk_categ);";
	
	echo $sql_insert_prod;
	
	$insert=$connexion->prepare ($sql_insert_prod);
	$insert->bindParam(":nom_produit", $_POST["nom_produit"]);
	$insert->bindParam(":desc_produit", $_POST["desc_produit"]);
	$insert->bindParam(":fk_categ", $_POST["fk_categ"]);

	$insert->execute();
}
?>
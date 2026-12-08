<?php
include ("../cnx.php");

$id = $_GET["id"];

if (isset($_POST["nom_produit"])) {
    $mode = "modifie";
    $sql = "UPDATE produit SET nom_produit=:nom, desc_produit=:desc, fk_categ=:categ 
            WHERE id_produit=:id";
    $modif = $connexion->prepare($sql);
    $modif->bindParam(":nom", $_POST["nom_produit"]);
    $modif->bindParam(":desc", $_POST["desc_produit"]);
    $modif->bindParam(":categ", $_POST["fk_categ"]);
    $modif->bindParam(":id", $id);
    $modif->execute();
} else {
    $mode = "formulaire";
    $sql = "SELECT * FROM produit WHERE id_produit = :id";
    $res = $connexion->prepare($sql);
    $res->bindParam(":id", $id);
    $res->execute();
    $res->setFetchMode(PDO::FETCH_OBJ);
    $produit = $res->fetch();

    $sql2 = "SELECT * FROM categorie";
    $categories = $connexion->query($sql2);
    $categories->setFetchMode(PDO::FETCH_OBJ);
}
?>
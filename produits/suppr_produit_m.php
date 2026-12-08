<?php
include ("../cnx.php");

$id = $_GET["id"];

if (isset($_POST["confirmer"])) {
    $mode = "supprime";
    $sql = "DELETE FROM produit WHERE id_produit = :id";
    $suppr = $connexion->prepare($sql);
    $suppr->bindParam(":id", $id);
    $suppr->execute();
} else {
    $mode = "confirmation";
    $sql = "SELECT * FROM produit WHERE id_produit = :id";
    $res = $connexion->prepare($sql);
    $res->bindParam(":id", $id);
    $res->execute();
    $res->setFetchMode(PDO::FETCH_OBJ);
    $produit = $res->fetch();
}
?>
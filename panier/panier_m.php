<?php
session_start();
include ("../cnx.php");

if (!isset($_SESSION["panier"])) {
    $_SESSION["panier"] = [];
}

// Ajouter un film au panier
if (isset($_GET["id"])) {
    $id = $_GET["id"];
    if (!in_array($id, $_SESSION["panier"])) {
        $_SESSION["panier"][] = $id;
    }
}

// Retirer un film du panier
if (isset($_GET["retirer"])) {
    $id = $_GET["retirer"];
    $_SESSION["panier"] = array_filter($_SESSION["panier"], function($v) use ($id) {
        return $v != $id;
    });
}

// Récupérer les films du panier
$films_panier = [];
if (!empty($_SESSION["panier"])) {
    foreach ($_SESSION["panier"] as $id_film) {
        $sql = "SELECT * FROM produit WHERE id_produit = :id";
        $res = $connexion->prepare($sql);
        $res->bindParam(":id", $id_film);
        $res->execute();
        $res->setFetchMode(PDO::FETCH_OBJ);
        $films_panier[] = $res->fetch();
    }
}
?>
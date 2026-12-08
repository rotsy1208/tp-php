<?php
session_start();
include ("../cnx.php");

if (isset($_POST["email"])) {
    $sql = "SELECT * FROM utilisateur WHERE email = :email";
    $res = $connexion->prepare($sql);
    $res->bindParam(":email", $_POST["email"]);
    $res->execute();
    $res->setFetchMode(PDO::FETCH_OBJ);
    $user = $res->fetch();

    if ($user && password_verify($_POST["mot_de_passe"], $user->mot_de_passe)) {
        $mode = "connecte";
        $_SESSION["user_id"] = $user->id_user;
        $_SESSION["user_nom"] = $user->prenom . " " . $user->nom;
    } else {
        $mode = "erreur";
    }
} else {
    $mode = "formulaire";
}
?>
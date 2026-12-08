<?php
include ("../cnx.php");

if (isset($_POST["email"])) {
    $mode = "inscrit";
    $mdp = password_hash($_POST["mot_de_passe"], PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO utilisateur (email, mot_de_passe, nom, prenom) 
            VALUES (:email, :mdp, :nom, :prenom)";
    $insert = $connexion->prepare($sql);
    $insert->bindParam(":email", $_POST["email"]);
    $insert->bindParam(":mdp", $mdp);
    $insert->bindParam(":nom", $_POST["nom"]);
    $insert->bindParam(":prenom", $_POST["prenom"]);
    $insert->execute();
} else {
    $mode = "formulaire";
}
?>
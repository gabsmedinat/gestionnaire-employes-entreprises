<?php

function binConnecte(){
    return isset($_SESSION["id_utilisateur"]); // À utiliser dans méthode authentifier
}

function verifier_mdp($mdp, $mdp2){
    return;
}   

function authentifier($courriel, $mdp){
    $utilisateur = chercherUtilisateur($courriel, $mdp);


    if($utilisateur && password_verify($mdp, $utilisateur["password"])){
        
        $_SESSION["id_utilisateur"] = $utilisateur["id"];
        $_SESSION["courriel_utilisateur"] = $utilisateur["email"];

        // regenerer le session pour securite
        session_regenerate_id(true);

        header("location: session/entreprises.php");

        return "Réussite";
    }else{
        echo "<h4 class='alert'>Erreur, l'utilisateur ou le mot de passe n'est pas valide</h4>";
        return "Erreur, l'utilisateur ou le mot de passe n'est pas valide";
    }
}

function connexionRequise(){
    if(!binConnecte()){
        header("location: ../connexion.php");
    }
}

    

?>
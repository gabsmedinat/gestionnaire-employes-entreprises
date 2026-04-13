<?php

    if(file_exists("includes/config.php")){
        require_once "includes/config.php";
        require_once "config/database.php";
        require_once "lib/fonctions_utiles.php";
        require_once "lib/fonctions_requetes.php";
    }else{
        require_once "../includes/config.php";
        require_once "../config/database.php";
        require_once "../lib/fonctions_utiles.php";
        require_once "../lib/fonctions_requetes.php";
    }


    session_start();
    // insèrer les autres parties de code ici 
    $db = new Database($host, $db_nom, $utilisateur, $mdp);     // TODO: Effacer de message 
    

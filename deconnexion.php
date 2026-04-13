<?php 

    require_once 'includes/init.php';
    
    $_SESSION = [];

    session_destroy();

    header("location: index.php?deconnexion=reussite");

?>
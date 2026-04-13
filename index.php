<?php
    require_once "includes/init.php";
    require_once "views/_en_tete.php";
?>

<?php if(binConnecte()){
    header("location: ./session/entreprises.php");
}else{
    header("location: connexion.php");
}

    
?>
    




<?php
require_once "config/database.php";
?>
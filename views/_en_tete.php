<?php 
    if(file_exists("includes/init.php")){
        include_once 'includes/init.php';         
    }else{
        include_once '../includes/init.php';
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/Projets/Projet2/public/style.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>     

    <title>Gestionnaire d'employés-entreprises</title>
</head>
<body>
    <!-- navigation.php -->
    <?php if(binConnecte()): 
        ?>
        <nav class="navLogin">
            <ul>
                <li><a class="navigation-login" href="../session/entreprises.php">Entreprises</a></li>
                <li><a class="navigation-login" href="../session/type_adresse.php">Type Adresse</a></li>
                <li><a class="navigation-login" href="../session/adresse.php">Adresse</a></li>
                <li><a class="navigation-login" href="../session/employe.php">Employé</a></li>
                <li><a class="navigation-login" href="../session/type_tel.php">Type de tel</a></li>
                <li><a class="navigation-login" href="../session/telephone.php">Téléphone</a></li>
                <li><a class="navigation-login" href="../deconnexion.php">Déconnexion</a></li>
            </ul>
        </nav>
    <?php else: ?>
        <nav class="nav">
            <ul>
                <li ><a class="navigation" href="contact.php">Contact</a></li>
                <li ><a class="navigation" href="inscription.php">S'inscrire</a></li>
                <li ><a class="navigation" href="connexion.php">Connexion</a></li>
            </ul>
        </nav>
    <?php endif; ?>
    


    

</body>
</html>
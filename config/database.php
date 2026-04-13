<?php 
// Création d'une classe base de données contenant des méthodes utilies pour la gestion d'une base de données en particulier. 
// Pour construire l'objet, on aura besoin des données de la base de données, l'utilisateur et son mot de passe.
class Database{
    public $pdo;                    // Variable contenant l'objet Database et ses méthodes
    function __construct($host, $nomBaseDonnees, $utilisateur, $mdp){
        try{
            // À l'intérieur d'un try-catch pour assurer de ne pase vulnerabiliser ma base de données en cas d'erreur.
            $this->pdo = new PDO("mysql:host=$host;dbname=$nomBaseDonnees",$utilisateur,$mdp);
            // echo "Connexion avec la base de données [$nomBaseDonnees] etablie ! En attente des étapes suivantes ...";
        }catch(PDOException $erreur){
            die("Erreur de connexion à base de données: " . $erreur->getMessage());
        }
    }
}
?>
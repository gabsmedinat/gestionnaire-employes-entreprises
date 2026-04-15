<?php 

    require_once "../includes/init.php";
    require_once "../views/_en_tete.php";

    connexionRequise();    
    $listeAdresses = obtenirDonnees("entreprise_address");
    $id = $_GET["id"];
    $donneesEntreprise = obtenirDonneesObjet("entreprise_address", "AddressID", $id);   
    
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        supprimerObjet("entreprise_address", "AddressID", $id);
        header("Location: adresse.php");
    }
?>


<!-- afficherEntreprises($listeAdresses) -->

<main style="margin-top: 10px;" >
    <h3 class="frmTitre">SUPPRIMER</h3>
    <section class="tableSuppression">
        <div class="nomTable">Liste d'adresses</div>
        <div style="color: var(--couleur-headerJaune); font-weight: bold; font-size: 20px; text-align: center" class="nomTable">Attention: Cette action est irréversible. Êtes-vous sûr(e) de vouloir continuer ?</div>
        <table>
            <tr class="thGauche"><th class="tblEntete" >Nom de l'entreprise</th><td class="celluleDetail"><?php echo $donneesEntreprise[0]["EntrepriseName"]; ?></td></tr>
            <tr class="thGauche"><th class="tblEntete" >Adresse Ligne 1</th><td class="celluleDetail"><?php echo $donneesEntreprise[0]["AddressLine1"]; ?></td></tr>
            <tr class="thGauche"><th class="tblEntete" >Adresse Ligne 2</th><td class="celluleDetail"><?php echo $donneesEntreprise[0]["AddressLine2"]; ?></td></tr>
            <tr class="thGauche"><th class="tblEntete" >Ville</th><td class="celluleDetail"><?php echo $donneesEntreprise[0]["City"]; ?></td></tr>
            <tr class="thGauche"><th class="tblEntete" >Province</th><td class="celluleDetail"><?php echo $donneesEntreprise[0]["Province"]; ?></td></tr>
            <tr class="thGauche"><th class="tblEntete" >Pays</th><td class="celluleDetail"><?php echo $donneesEntreprise[0]["Country"]; ?></td></tr>
            <tr class="thGauche"><th class="tblEntete" >Code Postale</th><td class="celluleDetail"><?php echo $donneesEntreprise[0]["PostalCode"]; ?></td></tr>
            <tr class="thGauche"><th class="tblEntete" >Site Web</th><td class="celluleDetail"><?php echo $donneesEntreprise[0]["WebSiteURL"]; ?></td></tr>
            <tr class="thGauche"><th class="tblEntete" >Date dernière modification</th><td class="celluleDetail"><?php echo $donneesEntreprise[0]["ModifiedDate"]; ?></td></tr>
            <tr class="thGauche"><th class="tblEntete" >Type d'adresse</th><td class="celluleDetail"><?php echo $donneesEntreprise[0]["AddressType"]; ?></td></tr>
        </table>
    </section>
    <div class="conteneurLiens">
        <form action="" method="post">
            <button class="btn btnSupprimer"  ><a>Supprimer</a></button> | <a class="lien-ajout-bas" href="adresse.php">Retour à la liste</a>
        </form>
    </div>
<main>


<?php 
    require_once "../views/_pied_page.php";

?>  
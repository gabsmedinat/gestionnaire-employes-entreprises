<?php 

    require_once "../includes/init.php";
    require_once "../views/_en_tete.php";

    connexionRequise();    
    $listeAdresses = obtenirDonnees("entreprise_address");
    $id = $_GET["id"];
    $donneesEntreprise = obtenirDonneesObjet("entreprise_address", "AddressID", $id);        
?>


<!-- afficherEntreprises($listeAdresses) -->

<main style="margin-top: 10px;" >
    <h3 class="frmTitre">DÉTAILS</h3>
    <section class="tableDetails">
        <div class="nomTable">Liste d'adresses</div>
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
        <a class="lien-ajout-bas" href="modifierAdresse.php?id=<?php echo $id ?>">Modifier</a> | <a class="lien-ajout-bas" href="adresse.php">Retour à la liste</a>
    </div>

<main>


<?php 
    require_once "../views/_pied_page.php";

?>  
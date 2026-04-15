<?php 

    require_once "../includes/init.php";
    require_once "../views/_en_tete.php";

    connexionRequise();    
    $id = $_GET["id"];

    $listeEntreprises = obtenirDonnees("entreprise_entreprise");
    $donneesEntreprise = obtenirDonneesObjet("entreprise_entreprise", "EntrepriseID", $id);

?>


<!-- afficherEntreprises($listeEntreprises) -->

<main style="margin-top: 10px;">
    <h3 class="frmTitre">DÉTAILS</h3>
    <section class="tableDetails">
        <div class="nomTable">Liste des entreprises</div>
        <table>
            <tr class="thGauche" ><th class="tblEntete" >Nom de l'entreprise</th> <td class="celluleDetail"><?php echo $donneesEntreprise[0]["EntrepriseName"]; ?></td></tr>
            <tr class="thGauche" ><th class="tblEntete" >Note de l'entreprise</th> <td class="celluleDetail"><?php echo $donneesEntreprise[0]["EntrepriseNote"]; ?></td></tr>
            <tr class="thGauche" ><th class="tblEntete" >Date d'inscription</th> <td class="celluleDetail"><?php echo $donneesEntreprise[0]["DateInscrit"]; ?></td></tr>
            <tr class="thGauche" ><th class="tblEntete" >Date de dernière modification</th > <td class="celluleDetail"><?php echo $donneesEntreprise[0]["DateMod"]; ?></td></tr>            
        </table>
    </section>
    <div class="conteneurLiens">
        <a class="lien-ajout-bas" href="modifierEntreprise.php?id=<?php echo $id ?>">Modifier</a> | <a class="lien-ajout-bas" href="entreprises.php">Retour à la liste</a>
    </div>

</main>


<?php 
    require_once "../views/_pied_page.php";

?>  
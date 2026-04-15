<?php 

    require_once "../includes/init.php";
    require_once "../views/_en_tete.php";

    connexionRequise();    
    $listeTypeAdresse = obtenirDonnees("entreprise_addresstype");
    $id = $_GET["id"];
    $donneesEntreprise = obtenirDonneesObjet("entreprise_addresstype", "AddressTypeID", $id);

?>


<!-- afficherEntreprises($listeTypeAdresse) -->

<main style="margin-top: 10px;">
    <h3 class="frmTitre">DÉTAILS</h3>
    <section class="tableDetails">
        <div class="nomTable">Liste des types d'adresse</div>
        <table>
            <tr class="thGauche"><th class="tblEntete" >Type d'adresse</th><td class="celluleDetail"><?php echo $donneesEntreprise[0]["AddressType"]; ?></td></tr>
            <tr class="thGauche"><th class="tblEntete" >Date de dernière modification</th><td class="celluleDetail"><?php echo $donneesEntreprise[0]["ModifiedDate"]; ?></td></tr>
        </table>
    </section>
    <div class="conteneurLiens">
        <a class="lien-ajout-bas" href="modifierTypeAdresse.php?id=<?php echo $id ?>">Modifier</a> | <a class="lien-ajout-bas" href="type_adresse.php">Retour à la liste</a>
    </div>

<main>


<?php 
    require_once "../views/_pied_page.php";

?>  
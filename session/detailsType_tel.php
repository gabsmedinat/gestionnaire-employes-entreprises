<?php 

    require_once "../includes/init.php";
    require_once "../views/_en_tete.php";

    connexionRequise();    
    $listeTypeTelephone = obtenirDonnees("employee_phonenumbertype");
    $id = $_GET["id"];
    $donneesEntreprise = obtenirDonneesObjet("employee_phonenumbertype", "PhoneNumberTypeID", $id);     
?>


<!-- afficherEntreprises($listeTypeTelephone) -->

<main style="margin-top: 10px;" >
    <h3 class="frmTitre">DÉTAILS</h3>
    <a class="lien-ajout" href="ajouterTypeTelephone.php">Ajouter un type de téléphone</a>
    <section class="tableDetails">
        <div class="nomTable">Liste des types de téléphone</div>
        <table>
            <tr class="thGauche"><th class="tblEntete" >Type de Téléphone</th><td class="celluleDetail"><?php echo $donneesEntreprise[0]["PhoneNumberType"]; ?></td></tr>
            <tr class="thGauche"><th class="tblEntete" >Date de dernière modification</th><td class="celluleDetail"><?php echo $donneesEntreprise[0]["ModifiedDate"]; ?></td></tr>
        </table>
    </section>
    <div class="conteneurLiens">
        <a class="lien-ajout-bas" href="modifierType_tel.php?id=<?php echo $id ?>">Modifier</a> | <a class="lien-ajout-bas" href="type_tel.php">Retour à la liste</a>
    </div>
<main>


<?php 
    require_once "../views/_pied_page.php";

?>  
<?php 

    require_once "../includes/init.php";
    require_once "../views/_en_tete.php";

    connexionRequise();    
    $listeEmployes = obtenirDonnees("employee_employee");
    $id = $_GET["id"];
    $donneesEntreprise = obtenirDonneesObjet("employee_employee", "EmployeeID", $id);     
?>


<!-- afficherEntreprises($listeEmployes) -->

<main style="margin-top: 10px;" >
    <h3 class="frmTitre">DÉTAILS</h3>
    <section class="tableDetails">
        <div class="nomTable">Liste d'employés</div>
        <table>
            <tr class="thGauche"><th class="tblEntete" >Identificateur de l'entreprise</th><td class="celluleDetail" ><?php echo $donneesEntreprise[0]["EntrepriseName"]; ?></td></tr>
            <tr class="thGauche"><th class="tblEntete" >Prénom </th><td class="celluleDetail" ><?php echo $donneesEntreprise[0]["FirstName"]; ?></td></tr>
            <tr class="thGauche"><th class="tblEntete" >Surnom </th><td class="celluleDetail" ><?php echo $donneesEntreprise[0]["MiddleName"]; ?></td></tr>
            <tr class="thGauche"><th class="tblEntete" >Nom </th><td class="celluleDetail" ><?php echo $donneesEntreprise[0]["LastName"]; ?></td></tr>
            <tr class="thGauche"><th class="tblEntete" >Sexe</th><td class="celluleDetail" ><?php echo $donneesEntreprise[0]["Gender"]; ?></td></tr>
            <tr class="thGauche"><th class="tblEntete" >Adresse Courriel</th><td class="celluleDetail" ><?php echo $donneesEntreprise[0]["EmailAddress"]; ?></td></tr>
            <tr class="thGauche"><th class="tblEntete" >Titre</th><td class="celluleDetail" ><?php echo $donneesEntreprise[0]["Titre"]; ?></td></tr>
            <tr class="thGauche"><th class="tblEntete" >Département</th><td class="celluleDetail" ><?php echo $donneesEntreprise[0]["Department"]; ?></td></tr>
            <tr class="thGauche"><th class="tblEntete" >Date dernière modification</th><td class="celluleDetail" ><?php echo $donneesEntreprise[0]["ModifiedDate"]; ?></td></tr>
        </table>
    </section>
    <div class="conteneurLiens">
        <a class="lien-ajout-bas" href="modifierEmploye.php?id=<?php echo $id ?>">Modifier</a> | <a class="lien-ajout-bas" href="employe.php">Retour à la liste</a>
    </div>
<main>


<?php 
    require_once "../views/_pied_page.php";

?>  
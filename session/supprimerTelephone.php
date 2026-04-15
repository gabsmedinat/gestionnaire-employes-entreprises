<?php 

    require_once "../includes/init.php";
    require_once "../views/_en_tete.php";

    connexionRequise();    
    $listeTelephones = obtenirDonnees("employee_phonenumber");
    $id = $_GET["id"];
    $donneesEntreprise = obtenirDonneesObjet("employee_phonenumber", "PhoneNumberID", $id);  
    if($_SERVER["REQUEST_METHOD"] === 'POST'){
        supprimerObjet("employee_phonenumber","PhoneNumberID",$id);
        header("location: telephone.php");
    }      
?>


<!-- afficherEntreprises($listeTelephones) -->

<main style="margin-top: 10px;" >
    <h3 class="frmTitre">SUPPRIMER</h3>
    <section class="tableSuppression">
        <div class="nomTable">Liste de téléphones</div>
        <table>
            <tr class="thGauche" ><th class="tblEntete" >Prénom</th><td class="celluleDetail" ><?php echo $donneesEntreprise[0]["FirstName"]; ?></td></tr>
            <tr class="thGauche" ><th class="tblEntete" >Nom</th><td class="celluleDetail" ><?php echo $donneesEntreprise[0]["LastName"]; ?></td></tr>
            <tr class="thGauche" ><th class="tblEntete" >Numéro de téléphone</th><td class="celluleDetail" ><?php echo $donneesEntreprise[0]["PhoneNumber"]; ?></td></tr>
            <tr class="thGauche" ><th class="tblEntete" >Type de téléphone</th><td class="celluleDetail" ><?php echo $donneesEntreprise[0]["PhoneNumberType"]; ?></td></tr>
            <tr class="thGauche" ><th class="tblEntete" >Date de dernière modification</th><td class="celluleDetail" ><?php echo $donneesEntreprise[0]["ModifiedDate"]; ?></td></tr>
        </table>
    </section>
    <div class="conteneurLiens">
        <form action="" method="post" >
            <button class="btn btnSupprimer" ><a >Supprimer</a></button> | <a class="lien-ajout-bas" href="telephone.php">Retour à la liste</a>
        </form>
    </div>
<main>


<?php 
    require_once "../views/_pied_page.php";

?>  
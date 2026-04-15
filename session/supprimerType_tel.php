<?php 

    require_once "../includes/init.php";
    require_once "../views/_en_tete.php";

    connexionRequise();    
    $listeTypeTelephone = obtenirDonnees("employee_phonenumbertype");
    $id = $_GET["id"];
    $donneesEntreprise = obtenirDonneesObjet("employee_phonenumbertype", "PhoneNumberTypeID", $id);      
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        supprimerObjet("employee_phonenumbertype","PhoneNumberTypeID",$id);
        header("location: type_tel.php");
    } 
?>


<!-- afficherEntreprises($listeTypeTelephone) -->

<main style="margin-top: 10px;" >
    <h3 class="frmTitre">SUPPRIMER</h3>
    <section class="tableSuppression">
        <div class="nomTable">Liste des types de téléphone</div>
        <div style="color: var(--couleur-headerJaune); font-weight: bold; font-size: 20px; text-align: center" class="nomTable">Attention: Cette action est irréversible. Êtes-vous sûr(e) de vouloir continuer ?</div>
        <table>
            <tr class="thGauche"><th class="tblEntete" >Type de Téléphone</th><td class="celluleDetail"><?php echo $donneesEntreprise[0]["PhoneNumberType"]; ?></td></tr>
            <tr class="thGauche"><th class="tblEntete" >Date de dernière modification</th><td class="celluleDetail"><?php echo $donneesEntreprise[0]["ModifiedDate"]; ?></td></tr>
        </table>
    </section>
    <div class="conteneurLiens">
        <form action="" method="post" >
            <button class="btn btnSupprimer" ><a >Supprimer</a></button> | <a class="lien-ajout-bas" href="type_tel.php">Retour à la liste</a>
        </form>
    </div>
<main>


<?php 
    require_once "../views/_pied_page.php";

?>  
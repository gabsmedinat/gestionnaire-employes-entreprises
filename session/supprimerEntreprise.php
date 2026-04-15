<?php 

    require_once "../includes/init.php";
    require_once "../views/_en_tete.php";

    connexionRequise();    
    $id = $_GET["id"];

    $listeEntreprises = obtenirDonnees("entreprise_entreprise");
    $donneesEntreprise = obtenirDonneesObjet("entreprise_entreprise", "EntrepriseID", $id);

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        supprimerObjet("entreprise_entreprise", "EntrepriseID", $id);
        header("location: entreprises.php");
    }
    
?>


<!-- afficherEntreprises($listeEntreprises) -->

<main style="margin-top: 10px;">
    <h3 class="frmTitre">SUPPRIMER</h3>
    <section class="tableSuppression">
        <div class="nomTable">Liste des entreprises</div>
        <div style="color: var(--couleur-headerJaune); font-weight: bold; font-size: 20px; text-align: center" class="nomTable">Attention: Cette action est irréversible. Êtes-vous sûr(e) de vouloir continuer ?</div>
        <table>
            <tr class="thGauche" ><th class="tblEntete" >Nom de l'entreprise</th> <td class="celluleDetail"><?php echo $donneesEntreprise[0]["EntrepriseName"]; ?></td></tr>
            <tr class="thGauche" ><th class="tblEntete" >Note de l'entreprise</th> <td class="celluleDetail"><?php echo $donneesEntreprise[0]["EntrepriseNote"]; ?></td></tr>
            <tr class="thGauche" ><th class="tblEntete" >Date d'inscription</th> <td class="celluleDetail"><?php echo $donneesEntreprise[0]["DateInscrit"]; ?></td></tr>
            <tr class="thGauche" ><th class="tblEntete" >Date de dernière modification</th> <td class="celluleDetail"><?php echo $donneesEntreprise[0]["DateMod"]; ?></td></tr>                   
        </table>
    </section>
    <div class="conteneurLiens">
        <form action="" method="post">
            <button class="btn btnSupprimer" ><a >Supprimer</a></button> | <a class="lien-ajout-bas" href="entreprises.php">Retour à la liste</a>
        </form>
    </div>
</main>


<?php 
    require_once "../views/_pied_page.php";

?>  
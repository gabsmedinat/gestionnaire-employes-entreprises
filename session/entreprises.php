<?php 

    require_once "../includes/init.php";
    require_once "../views/_en_tete.php";

    connexionRequise();
    $listeEntreprises = obtenirDonnees("entreprise_entreprise");
?>


<!-- afficherEntreprises($listeEntreprises) -->

<main style="margin-top: 10px;">
    <h3 class="frmTitre">ENTREPRISES</h3>
    <a class="lien-ajout" href="ajouterEntreprise.php">Ajouter une entreprise</a>
    <section class="tableMenuPrincipal">
        <div class="nomTable">Liste des entreprises</div>
        <table>
            <tr class="ligneEntetes ">
                <th class="tblEntete" >Nom de l'entreprise</th>
                <th class="tblEntete" >Note de l'entreprise</th>
                <th class="tblEntete" >Date d'inscription</th>
                <th class="tblEntete" >Date de dernière modification</th>
                <th class="tblEntete cellule-btn" ></th>
                <th class="tblEntete cellule-btn" ></th>
                <th class="tblEntete cellule-btn" ></th>
            </tr>
            <?php foreach($listeEntreprises as $entreprise){ ?>
                <tr>
                    <td class="cellule" ><?php echo $entreprise["EntrepriseName"]; ?></td>
                    <td class="cellule" ><?php echo $entreprise["EntrepriseNote"]; ?></td>
                    <td class="cellule" ><?php echo $entreprise["DateInscrit"]; ?></td>
                    <td class="cellule" ><?php echo $entreprise["DateMod"]; ?></td>

                    <td class="cellule-btn" ><?php ?><button class="btn btnModifier" ><a href="modifierEntreprise.php?id=<?php echo $entreprise["EntrepriseID"]; ?>">Modifier</a></button></td>
                    <td class="cellule-btn" ><?php ?><button class="btn btnDetail" ><a href="detailsEntreprise.php?id=<?php echo $entreprise["EntrepriseID"]; ?>">Detail</a></button></td>
                    <td class="cellule-btn" ><?php ?><button class="btn btnSupprimer" ><a href="supprimerEntreprise.php?id=<?php echo $entreprise["EntrepriseID"]; ?>">Supprimer</a></button></td>
                </tr>
            <?php } ?>
        </table>
    </section>

</main>


<?php 
    require_once "../views/_pied_page.php";

?>  
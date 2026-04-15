<?php 

    require_once "../includes/init.php";
    require_once "../views/_en_tete.php";

    connexionRequise();    
    $listeTypeAdresse = obtenirDonnees("entreprise_addresstype");
?>


<!-- afficherEntreprises($listeTypeAdresse) -->

<main style="margin-top: 10px;">
    <h3 class="frmTitre">TYPES D'ADRESSE</h3>
    <a class="lien-ajout" href="ajouterTypeAdresse.php">Ajouter un type d'adresse</a>
    <section class="tableMenuPrincipal">
        <div class="nomTable">Liste des types d'adresse</div>
        <table>
            <tr class="ligneEntetes ">
                <th class="tblEntete" >Type d'adresse</th>
                <th class="tblEntete" >Date de dernière modification</th>
                <th class="tblEntete cellule-btn" ></th>
                <th class="tblEntete cellule-btn" ></th>
                <th class="tblEntete cellule-btn" ></th>
            </tr>
            <?php foreach($listeTypeAdresse as $typeAdresse){ ?>
                <tr>
                    <td class="cellule" ><?php echo $typeAdresse["AddressType"]; ?></td>
                    <td class="cellule" ><?php echo $typeAdresse["ModifiedDate"]; ?></td>
                    <td class="cellule-btn" ><?php ?><button class="btn btnModifier" ><a href="modifierTypeAdresse.php?id=<?php echo $typeAdresse['AddressTypeID']; ?>">Modifier</a></button></td>
                    <td class="cellule-btn" ><?php ?><button class="btn btnDetail" ><a href="detailsTypeAdresse.php?id=<?php echo $typeAdresse['AddressTypeID']; ?>">Detail</a></button></td>
                    <td class="cellule-btn" ><?php ?><button class="btn btnSupprimer" ><a href="supprimerTypeAdresse.php?id=<?php echo $typeAdresse['AddressTypeID']; ?>">Supprimer</a></button></td>
                </tr>
            <?php } ?>
        </table>
    </section>

<main>


<?php 
    require_once "../views/_pied_page.php";

?>  
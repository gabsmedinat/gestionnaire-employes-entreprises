<?php 

    require_once "../includes/init.php";
    require_once "../views/_en_tete.php";

    connexionRequise();
    $listeAdresses = obtenirDonnees("entreprise_address");

    
?>


<!-- afficherEntreprises($listeAdresses) -->

<main style="margin-top: 10px;" >
    <h3 class="frmTitre">ADRESSES</h3>
    <a class="lien-ajout" href="ajouterAdresse.php">Ajouter une adresse</a>
    <section class="tableMenuPrincipal">
        <div class="nomTable">Liste d'adresses</div>
        <table>
            <tr class="ligneEntetes ">
                <th class="tblEntete" >Nom de<br>l'entreprise</th>
                <th class="tblEntete" >Adresse<br>Ligne 1</th>
                <th class="tblEntete" >Adresse<br>Ligne 2</th>
                <th class="tblEntete" >Ville</th>
                <th class="tblEntete" >Province</th>
                <th class="tblEntete" >Pays</th>
                <th class="tblEntete" >Code<br>Postale</th>
                <th class="tblEntete" >Site Web</th>
                <th class="tblEntete" >Date dernière<br>modification</th>
                <th class="tblEntete" >Type<br>d'adresse</th>
                <th class="tblEntete cellule-btn" ></th>
                <th class="tblEntete cellule-btn" ></th>
                <th class="tblEntete cellule-btn" ></th>
            </tr>
            <?php foreach($listeAdresses as $adresse){ ?>
                <tr>
                    <td class="cellule" ><?php echo $adresse["EntrepriseName"]; ?></td>
                    <td class="cellule" ><?php echo $adresse["AddressLine1"]; ?></td>
                    <td class="cellule" ><?php echo $adresse["AddressLine2"]; ?></td>
                    <td class="cellule" ><?php echo $adresse["City"]; ?></td>
                    <td class="cellule" ><?php echo $adresse["Province"]; ?></td>
                    <td class="cellule" ><?php echo $adresse["Country"]; ?></td>
                    <td class="cellule" ><?php echo $adresse["PostalCode"]; ?></td>
                    <td class="cellule" ><a style=" color: var(--couleur-accent); text-decoration: underline; font-weight: normal; font-size: 17px;" href="https://<?php echo $adresse["WebSiteURL"]; ?>"><?php echo $adresse["WebSiteURL"]; ?></a></td>
                    <td class="cellule" ><?php echo $adresse["ModifiedDate"]; ?></td>
                    <td class="cellule" ><?php echo $adresse["AddressType"]; ?></td>
                    <td class="cellule-btn" ><?php ?><button class="btn btnModifier" ><a href="modifierAdresse.php?id=<?php echo $adresse["AddressID"]; ?>">Modifier</a></button></td>
                    <td class="cellule-btn" ><?php ?><button class="btn btnDetail" ><a href="detailsAdresse.php?id=<?php echo $adresse["AddressID"]; ?>">Detail</a></button></td>
                    <td class="cellule-btn" ><?php ?><button class="btn btnSupprimer" ><a href="supprimerAdresse.php?id=<?php echo $adresse["AddressID"]; ?>">Supprimer</a></button></td>
                </tr>
            <?php } ?>
        </table>
    </section>

<main>


<?php 
    require_once "../views/_pied_page.php";

?>  
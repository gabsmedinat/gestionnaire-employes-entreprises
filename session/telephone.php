<?php 

    require_once "../includes/init.php";
    require_once "../views/_en_tete.php";

    connexionRequise();    
    $listeTelephones = obtenirDonnees("employee_phonenumber");
?>


<!-- afficherEntreprises($listeTelephones) -->

<main style="margin-top: 10px;" >
    <h3 class="frmTitre">TÉLÉPHONES</h3>
    <a class="lien-ajout" href="ajouterTelephone.php">Ajouter un nouveau téléphone</a>
    <section class="tableMenuPrincipal">
        <div class="nomTable">Liste de téléphones <br></div>
        <table>
            <tr class="ligneEntetes ">
                <th class="tblEntete" >Prénom</th>
                <th class="tblEntete" >Nom</th>
                <th class="tblEntete" >Numéro de<br>téléphone</th>
                <th class="tblEntete" >Type de<br>téléphone</th>
                <th class="tblEntete" >Date de dernière modification</th>
                <th class="tblEntete cellule-btn" ></th>
                <th class="tblEntete cellule-btn" ></th>
                <th class="tblEntete cellule-btn" ></th>
            </tr>
            <?php foreach($listeTelephones as $telephone){ ?>
                <tr>
                    <td class="cellule" ><?php echo $telephone["FirstName"]; ?></td>
                    <td class="cellule" ><?php echo $telephone["LastName"]; ?></td>
                    <td class="cellule" ><?php echo $telephone["PhoneNumber"]; ?></td>
                    <td class="cellule" ><?php echo $telephone["PhoneNumberType"]; ?></td>
                    <td class="cellule" ><?php echo $telephone["ModifiedDate"]; ?></td>
                    <td class="cellule-btn" ><?php ?><button class="btn btnModifier" ><a href="modifierTelephone.php?id=<?php echo $telephone["PhoneNumberID"] ?>">Modifier</a></button></td>
                    <td class="cellule-btn" ><?php ?><button class="btn btnDetail" ><a href="detailsTelephone.php?id=<?php echo $telephone["PhoneNumberID"] ?>">Detail</a></button></td>
                    <td class="cellule-btn" ><?php ?><button class="btn btnSupprimer" ><a href="supprimerTelephone.php?id=<?php echo $telephone["PhoneNumberID"] ?>">Supprimer</a></button></td>
                </tr>
            <?php } ?>
        </table>
    </section>

<main>


<?php 
    require_once "../views/_pied_page.php";

?>  
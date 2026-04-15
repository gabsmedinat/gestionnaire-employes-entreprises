<?php 

    require_once "../includes/init.php";
    require_once "../views/_en_tete.php";

    connexionRequise();    
    $listeTypeTelephone = obtenirDonnees("employee_phonenumbertype");
?>


<!-- afficherEntreprises($listeTypeTelephone) -->

<main style="margin-top: 10px;" >
    <h3 class="frmTitre">TYPES DE TÉLÉPHONE</h3>
    <a class="lien-ajout" href="ajouterTypeTelephone.php">Ajouter un type de téléphone</a>
    <section class="tableMenuPrincipal">
        <div class="nomTable">Liste des types de téléphone</div>
        <table>
            <tr class="ligneEntetes ">
                <th class="tblEntete" >Type de<br>Téléphone</th>
                <th class="tblEntete" >Date de dernière<br>modification</th>
                <th class="tblEntete cellule-btn" ></th>
                <th class="tblEntete cellule-btn" ></th>
                <th class="tblEntete cellule-btn" ></th>
            </tr>
            <?php foreach($listeTypeTelephone as $typeAdresse){ ?>
                <tr>
                    <td class="cellule" ><?php echo $typeAdresse["PhoneNumberType"]; ?></td>
                    <td class="cellule" ><?php echo $typeAdresse["ModifiedDate"]; ?></td>
                    <td class="cellule-btn" ><?php ?><button class="btn btnModifier" ><a href="modifierType_tel.php?id=<?php echo $typeAdresse['PhoneNumberTypeID']; ?>">Modifier</a></button></td>
                    <td class="cellule-btn" ><?php ?><button class="btn btnDetail" ><a href="detailsType_tel.php?id=<?php echo $typeAdresse['PhoneNumberTypeID']; ?>">Detail</a></button></td>
                    <td class="cellule-btn" ><?php ?><button class="btn btnSupprimer" ><a href="supprimerType_tel.php?id=<?php echo $typeAdresse['PhoneNumberTypeID']; ?>">Supprimer</a></button></td>
                </tr>
            <?php } ?>
        </table>
    </section>

<main>


<?php 
    require_once "../views/_pied_page.php";

?>  
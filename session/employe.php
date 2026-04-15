<?php 

    require_once "../includes/init.php";
    require_once "../views/_en_tete.php";

    connexionRequise();    
    $listeEmployes = obtenirDonnees("employee_employee");
?>


<!-- afficherEntreprises($listeEmployes) -->

<main style="margin-top: 10px;" >
    <h3 class="frmTitre">EMPLOYÉS</h3>
    <a class="lien-ajout" href="ajouterEmploye.php">Ajouter un employé</a>
    <section class="tableMenuPrincipal">
        <div class="nomTable">Liste d'employés</div>
        <table>
            <tr class="ligneEntetes ">  
                <!-- <th class="tblEntete" >ID <br>employé</th>´ -->
                <th class="tblEntete" >Entreprise</th>
                <th class="tblEntete" >Prénom </th>
                <th class="tblEntete" >Surnom </th>
                <th class="tblEntete" >Nom </th>
                <th class="tblEntete" >Sexe</th>
                <th class="tblEntete" >Adresse Courriel</th>
                <th class="tblEntete" >Titre</th>
                <th class="tblEntete" >Département</th>
                <th class="tblEntete" >Date dernière<br>modification</th>
                <th class="tblEntete cellule-btn" ></th>
                <th class="tblEntete cellule-btn" ></th>
                <th class="tblEntete cellule-btn" ></th>
            </tr>
            <?php foreach($listeEmployes as $employe){ ?>
                <tr>
                    <!-- <td class="cellule" ><?php //echo $employe["EmployeeID"]; ?></td> -->
                    <td class="cellule" ><?php echo $employe["EntrepriseName"]; ?></td>
                    <td class="cellule" ><?php echo $employe["FirstName"]; ?></td>
                    <td class="cellule" ><?php echo $employe["MiddleName"]; ?></td>
                    <td class="cellule" ><?php echo $employe["LastName"]; ?></td>
                    <td class="cellule" ><?php echo $employe["Gender"]; ?></td>
                    <td class="cellule" ><?php echo $employe["EmailAddress"]; ?></td>
                    <td class="cellule" ><?php echo $employe["Titre"]; ?></td>
                    <td class="cellule" ><?php echo $employe["Department"]; ?></td>
                    <td class="cellule" ><?php echo $employe["ModifiedDate"]; ?></td>
                    <td class="cellule-btn" ><?php ?><button class="btn btnModifier" ><a href="modifierEmploye.php?id=<?php echo $employe["EmployeeID"]; ?>">Modifier</a></button></td>
                    <td class="cellule-btn" ><?php ?><button class="btn btnDetail" ><a href="detailsEmploye.php?id=<?php echo $employe["EmployeeID"]; ?>">Detail</a></button></td>
                    <td class="cellule-btn" ><?php ?><button class="btn btnSupprimer" ><a href="supprimerEmploye.php?id=<?php echo $employe["EmployeeID"]; ?>">Supprimer</a></button></td>
                </tr>
            <?php } ?>
        </table>
    </section>

<main>


<?php 
    require_once "../views/_pied_page.php";

?>  
<?php 

    require_once "../includes/init.php";
    require_once "../views/_en_tete.php";

    connexionRequise();    
    $listeEmployes = obtenirDonnees("employee_employee");
    $listeTypesTelephone = obtenirDonnees("employee_phonenumbertype");

    $objetID = $_GET["id"];
    $donneesActuelles = obtenirDonneesObjet("employee_phonenumber","PhoneNumberID",$objetID);    

    if($_SERVER["REQUEST_METHOD"]==="POST"){
        /* Nettoyage des données saisies par l'utilisateur */
        $employeID = intval(filter_input(INPUT_POST, "nomEmploye", FILTER_SANITIZE_SPECIAL_CHARS));
        $typeTelephone = intval(filter_input(INPUT_POST,"typeTelephone", FILTER_SANITIZE_SPECIAL_CHARS));
        $numTelephone= filter_input(INPUT_POST,"numeroTelephone", FILTER_SANITIZE_SPECIAL_CHARS);
        
        
        /* Envoi de données au Serveur */
        $reponse = modifierTelephone($employeID, $typeTelephone, $numTelephone, $objetID);
        if($reponse["success"]) header("location: telephone.php");
    }

?>

<main style="margin-top: 10px;">
    <h3 class="frmTitre">MODIFIER</h3>
    <section class="tableMenuModifier">
        <div class="nomTable">Modifier un numéro de téléphone</div>

        <div style="background-color: white; padding: 20px; border-radius: 0 0 5px 5px;">
            <form id="frmAjouter" action="" method="post">
                <table style="margin-top: 10px; padding: 10px; height: 100%; width: 100%; ">
                    <tr > 
                        <th class="thGauche" style="width: 20%; white-space: nowrap; padding: 8px 0;">Nom de l'employé </th>
                        <td style="width: 100% ">
                            <select class="inputSeuleLigne" style="width: 50%;" name="nomEmploye" id="ddlNomEmploye">
                                    <option value="">Choisir une entreprise</option>
                                <?php foreach($listeEmployes as $employe){ ?>
                                    <option <?php echo ($donneesActuelles[0]["EmployeeID"]==$employe["EmployeeID"]) ? "selected" : ""; ?> value="<?php echo $employe['EmployeeID'] ?>"><?php echo $employe['FirstName'] . " " . $employe['MiddleName'] . " " . $employe['LastName'];?></option>;
                                <?php } ?>
                            </select>
                        </td>
                    </tr>
                    <tr >
                        <th style="padding: 8px 0;" class="thGauche">Type de numéro de téléphone</th>
                        <td style="width: 100% ">
                            <select class="inputSeuleLigne" style="width: 50%;" name="typeTelephone" id="ddltypeTelephone">
                                <option value="">Choisir le type de téléphone</option>
                                <?php foreach($listeTypesTelephone as $typeTel){ ?>
                                    <option <?php echo ($donneesActuelles[0]["PhoneNumberType"]==$typeTel["PhoneNumberType"]) ? "selected" : ""; ?> value="<?php echo $typeTel['PhoneNumberTypeID'] ?>"><?php echo $typeTel['PhoneNumberType'];?></option>;
                                <?php } ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th style="padding: 8px 0;" class="thGauche">Numéro de téléphone</th>
                        <td><input class="inputSeuleLigne" value="<?php echo $donneesActuelles[0]["PhoneNumber"]; ?>" name="numeroTelephone" id="inputNumeroTelephone" type="text" style="width: 50%;"></td>
                    </tr>
                                                    
                    <tr>  <!-- bouton Ajouter -->
                        <th style="padding: 8px 0;"></th>
                        <td colspan="1" >
                            <input id="btnSubmit" class="btn btnAjouter" type="button" value="Enregistrer" style="margin-top: 10px;">
                            <span  id="spanNotification" class="lblChampsFormulaireAlterne"> </span>
                        </td>
                    </tr>
                </table>
            </form>
        </div>
    </section>
    <a  class="lien-retour" href="telephone.php">Retour à la liste</a>    
</main>

<?php 
    require_once "../views/_pied_page.php";
?>
<script>
    /* Vérification des données saisies par l'utilisateur */
    $(document).ready(function(){
        let regexNumTelephone = /^\d{10}$/;
        $("#btnSubmit").click(function(){
            let nomEmploye = $("#ddlNomEmploye").val();
            let typeTelephone = $("#ddltypeTelephone").val();
            let numTelephone = $("#inputNumeroTelephone").val();

            if(nomEmploye != "" && typeTelephone != "" && numTelephone != ""){
                if(regexNumTelephone.test(numTelephone)){
                    $("#inputNumeroTelephone").removeClass("sErreur");
                    $("#frmAjouter").submit();
                }else{
                    $("#spanNotification").text("Format du numéro de téléphone incorrect (10 digits)");
                    $("#inputNumeroTelephone").addClass("sErreur");
                }
            }else{
                /* Indicateur visuel pour chaque input (ou selecteur) */
                (!nomEmploye) ? $("#ddlNomEmploye").addClass("sErreur") : $("#ddlNomEmploye").removeClass("sErreur") ; 
                (!typeTelephone) ? $("#ddltypeTelephone").addClass("sErreur") : $("#ddltypeTelephone").removeClass("sErreur") ; 
                (!numTelephone) ? $("#inputNumeroTelephone").addClass("sErreur") : $("#inputNumeroTelephone").removeClass("sErreur") ; 

                /* Message d'erreur*/                
                $("#spanNotification").text("Veuillez remplir le formulaire au complet. Si employé ou type téléphone vides, il faut en créer davantage");
            }
        });

    });

</script>
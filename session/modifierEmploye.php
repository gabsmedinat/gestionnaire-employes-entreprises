<?php 

    require_once "../includes/init.php";
    require_once "../views/_en_tete.php";

    connexionRequise();    
    $listeEntreprises = obtenirDonnees("entreprise_entreprise");
    $objetID = $_GET["id"];
    $donneesActuelles = obtenirDonneesObjet("employee_employee","EmployeeID", $objetID);

    if($_SERVER["REQUEST_METHOD"]==="POST"){
        /* Nettoyage des données saisies par l'utilisateur */
        $prenom = filter_input(INPUT_POST, "prenom", FILTER_SANITIZE_SPECIAL_CHARS);
        $surnom = filter_input(INPUT_POST,"surnom", FILTER_SANITIZE_SPECIAL_CHARS);
        $nom = filter_input(INPUT_POST,"nom", FILTER_SANITIZE_SPECIAL_CHARS);
        $sexe = filter_input(INPUT_POST,"sexe", FILTER_SANITIZE_SPECIAL_CHARS);
        $email = filter_input(INPUT_POST,"email", FILTER_SANITIZE_SPECIAL_CHARS);
        $entreprise = intval(filter_input(INPUT_POST, "entreprise", FILTER_SANITIZE_SPECIAL_CHARS));
        $titre = filter_input(INPUT_POST,"titre",FILTER_SANITIZE_SPECIAL_CHARS);
        $departement = filter_input(INPUT_POST,"departement",FILTER_SANITIZE_SPECIAL_CHARS);
 
        
        /* Envoi de données au Serveur */
        $reponse = modifierEmploye($prenom, $surnom, $nom, $sexe, $email, $entreprise, $titre, $departement, $objetID);
        if($reponse["success"]) header("location: employe.php");
    }

?>

<main style="margin-top: 10px;">
    <h3 class="frmTitre">MODIFIER</h3>
    <section class="tableMenuModifier">
        <div class="nomTable">Modification d'un employé</div>

        <div style="background-color: white; padding: 20px; border-radius: 0 0 5px 5px;">
            <form id="frmAjouter" action="" method="post">
                <table style="margin-top: 10px; padding: 10px; height: 100%; width: 100%; ">
                    <tr > 
                        <tr>
                            <th style="padding: 8px 0;" class="thGauche">Prénom</th>
                        <td><input class="inputSeuleLigne" name="prenom" id="inputPrenom" type="text" value="<?php echo $donneesActuelles[0]["FirstName"]; ?>" style="width: 50%;"></td>
                    </tr>
                    <tr > 
                        <tr>
                            <th style="padding: 8px 0;" class="thGauche">Surnom</th>
                        <td><input class="inputSeuleLigne" name="surnom" id="inputSurnom" type="text" value="<?php echo $donneesActuelles[0]["MiddleName"]; ?>" style="width: 50%;"></td>
                    </tr>                
                    <tr > 
                        <tr>
                            <th style="padding: 8px 0;" class="thGauche">Nom</th>
                        <td><input class="inputSeuleLigne" name="nom" id="inputNom" type="text" value="<?php echo $donneesActuelles[0]["LastName"]; ?>" style="width: 50%;"></td>
                    </tr>
                    <tr>
                        <th style="padding: 8px 0;" class="thGauche">Sexe</th>
                        <td>
                            <select class="inputSeuleLigne" name="sexe" id="ddlSexe" style="width: 50%">
                                <option value="">Choisir le sexe de l'employé</option>
                                <option <?php echo ($donneesActuelles[0]["Gender"] == "Masculin") ? "selected":""; ?> value="Masculin">Masculin</option>
                                <option <?php echo ($donneesActuelles[0]["Gender"] == "Féminin") ? "selected":""; ?> value="Féminin">Féminin</option>
                            </select>
                        </td>
                    </tr>                
                    <tr>
                        <th style="padding: 8px 0;" class="thGauche">Adresse Courriel</th>
                        <td><input class="inputSeuleLigne" name="email" id="inputEmail" type="text" value="<?php echo $donneesActuelles[0]["EmailAddress"]; ?>" style="width: 50%;"></td>
                    </tr>
                    <tr>
                        <th style="padding: 8px 0;" class="thGauche">Entreprise</th>
                        <td><select class="inputSeuleLigne" name="entreprise" id="ddlEntreprise" style="width: 50%;">
                            <option value="">Choisir le nom de l'entreprise</option>
                            <?php foreach($listeEntreprises as $entreprise){?>
                                <option <?php echo ($donneesActuelles[0]["EntrepriseName"] == $entreprise["EntrepriseName"]) ? "selected":""; ?> value="<?php echo $entreprise['EntrepriseID'] ?>"><?php echo $entreprise['EntrepriseName'] ?></option>
                            <?php } ?>
                        </select></td>
                    </tr>
                    <tr>
                        <th style="padding: 8px 0;" class="thGauche">Titre</th>
                        <td><input class="inputSeuleLigne" name="titre" id="inputTitre" type="text" value="<?php echo $donneesActuelles[0]["Titre"]; ?>" style="width: 50%;"></td>
                    </tr>
                    <tr>
                        <th style="padding: 8px 0;" class="thGauche">Département</th>
                        <td><input class="inputSeuleLigne" name="departement" id="inputDepartement" type="text" value="<?php echo $donneesActuelles[0]["Department"]; ?>" style="width: 50%;"></td>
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
    <a  class="lien-retour" href="employe.php">Retour à la liste</a>

</main>

<?php 
    require_once "../views/_pied_page.php";
?>
<script>
    /* Vérification des données saisies par l'utilisateur */
    $(document).ready(function(){
        let regexCourriel = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        $("#btnSubmit").click(function(){
            let prenom = $("#inputPrenom").val();
            let surnom = $("#inputSurnom").val();
            let nom = $("#inputNom").val();
            let sexe = $("#ddlSexe").val();
            let email = $("#inputEmail").val();
            let entreprise = $("#ddlEntreprise").val();
            let titre = $("#inputTitre").val();
            let departement = $("#inputDepartement").val();
            
            if(prenom != "" && surnom != "" &&  nom != "" && sexe != "" && email != "" && entreprise != "" && titre != "" && departement != "" ){
                console.log("Je suis ici");
                if(regexCourriel.test(email)){
                    $("#inputEmail").removeClass("sErreur");  
                    $("#spanNotification").text("");               
                    $("#frmAjouter").submit();
                }else{
                    $("#spanNotification").text("Format du courriel: nom@courriel.com");
                    $("#inputEmail").addClass("sErreur");
                }

            }else{
                /* Indicateur visuel pour chaque input (ou selecteur) */
                (!prenom) ? $("#inputPrenom").addClass("sErreur") : $("#inputPrenom").removeClass("sErreur") ; 
                (!surnom) ? $("#inputSurnom").addClass("sErreur") : $("#inputSurnom").removeClass("sErreur") ; 
                (!nom) ? $("#inputNom").addClass("sErreur") : $("#inputNom").removeClass("sErreur") ; 
                (!sexe) ? $("#ddlSexe").addClass("sErreur") : $("#ddlSexe").removeClass("sErreur") ; 
                (!email) ? $("#inputEmail").addClass("sErreur") : $("#inputEmail").removeClass("sErreur") ; 
                (!entreprise) ? $("#ddlEntreprise").addClass("sErreur") : $("#ddlEntreprise").removeClass("sErreur") ;                 
                (!titre) ? $("#inputTitre").addClass("sErreur") : $("#inputTitre").removeClass("sErreur") ; 
                (!departement)  ? $("#inputDepartement").addClass("sErreur") : $("#inputDepartement").removeClass("sErreur") ; 

                /* Message d'erreur avec "HINT" pour créér une table "Entreprise" avant de remplir ce formulaire */
                $("#spanNotification").text("Veuillez remplir le formulaire au complet. Si Nom Entreprise est vide, il faut en créer davantage");
            }
        });

    });

</script>
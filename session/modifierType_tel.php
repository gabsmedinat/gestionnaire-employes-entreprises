<?php 

    require_once "../includes/init.php";
    require_once "../views/_en_tete.php";

    connexionRequise();    
    $objetID = $_GET["id"];
    $donneesActuelles = obtenirDonneesObjet("employee_phonenumbertype","PhoneNumberTypeID",$objetID);

    if($_SERVER["REQUEST_METHOD"]==="POST"){
        /* Nettoyage des données saisies par l'utilisateur */
        $typeTelephone = filter_input(INPUT_POST, "typeTelephone", FILTER_SANITIZE_SPECIAL_CHARS);

        /* Envoi de données au Serveur */
        $reponse = modifiertypeTelephone($typeTelephone, $objetID);
        if($reponse["success"]) header("location: type_tel.php");
    }

?>

<main style="margin-top: 10px;">
    <h3 class="frmTitre">MODIFIER</h3>
    <section class="tableMenuModifier">
        <div class="nomTable">Modifier le type de téléphone</div>

        <div style="background-color: white; padding: 20px; border-radius: 0 0 5px 5px;">
            <form id="frmAjouter" action="" method="post">
                <table style="margin-top: 10px; padding: 10px; height: 100%; width: 100%; ">
                    <tr>
                        <th class="thGauche" style="width: 20%; white-space: nowrap;">Type de téléphone</th>
                        <td><input class="inputSeuleLigne" name="typeTelephone" id="inputTypeTelephone" type="text" value="<?php echo $donneesActuelles[0]["PhoneNumberType"] ?>" style="width: 50%;"></td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <input id="btnSubmit" class="btn btnAjouter" type="button" value="Enregistrer" style="margin-top: 10px;">
                            <span  id="spanNotification" class="lblChampsFormulaireAlterne"> </span>
                        </td>
                    </tr>
                </table>
            </form>
        </div>
    </section>
    <a  class="lien-retour" href="type_tel.php">Retour à la liste</a>

</main>

<?php 
    require_once "../views/_pied_page.php";
?>
<script>
    /* Vérification des données saisies par l'utilisateur */
    $(document).ready(function(){
        $("#btnSubmit").click(function(){
            let typeTelephone = $("#inputTypeTelephone").val();
            if(typeTelephone != ""){
                $("#frmAjouter").submit();
            }else{
                /* Indicateur visuel pour chaque input (ou selecteur) */
                (!typeTelephone) ? $("#inputTypeTelephone").addClass("sErreur") : $("#inputNomEntreprise").removeClass("sErreur") ; 

                /* Message d'erreur*/                
                if(!typeTelephone){
                    $("#spanNotification").text("Veuillez saisir un type de téléphone");
                }else{
                     $("#spanNotification").text("");
                }
            }
        });
    });

</script>
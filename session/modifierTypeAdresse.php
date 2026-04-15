<?php 

    require_once "../includes/init.php";
    require_once "../views/_en_tete.php";

    connexionRequise();    
    $idObjet = $_GET["id"];
    $donneesObjet = obtenirDonneesObjet("entreprise_addresstype", "AddressTypeID", $idObjet);

    if($_SERVER["REQUEST_METHOD"]==="POST"){
        /* Nettoyage des données saisies par l'utilisateur */
        $typeAdresse = filter_input(INPUT_POST, "typeAdresse", FILTER_SANITIZE_SPECIAL_CHARS);

        /* Envoi de données au Serveur */
        $reponse = modifierTypeAdresse($typeAdresse, $idObjet);
        if($reponse["success"]) header("location: type_adresse.php");
    }

?>

<main style="margin-top: 10px;">
    <h3 class="frmTitre">MODIFIER</h3>
    <section class="tableMenuModifier">
        <div class="nomTable">Modifier le type d'adresse</div>

        <div style="background-color: white; padding: 20px; border-radius: 0 0 5px 5px;">
            <form id="frmAjouter" action="" method="post">
                <table style="margin-top: 10px; padding: 10px; height: 100%; width: 100%; ">
                    <tr>
                        <th class="thGauche" style="width: 20%; white-space: nowrap;">Type d'adresse </th>
                        <td><input class="inputSeuleLigne" value="<?php echo $donneesObjet[0]["AddressType"] ?>" name="typeAdresse" id="inputtypeAdresse" type="text" style="width: 50%;"></td>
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
    <a  class="lien-retour" href="type_Adresse.php">Retour à la liste</a>

</main>

<?php 
    require_once "../views/_pied_page.php";
?>
<script>
    /* Vérification des données saisies par l'utilisateur */
    $(document).ready(function(){
        /* Validation de saisie de courriel électronique */

        $("#btnSubmit").click(function(){
            let typeAdresse = $("#inputtypeAdresse").val();
            if(typeAdresse != ""){
                $("#frmAjouter").submit();
            }else{
                /* Indicateur visuel pour chaque input (ou selecteur) */
                (!typeAdresse) ? $("#inputtypeAdresse").addClass("sErreur") : $("#inputtypeAdresse").removeClass("sErreur") ; 

                /* Message d'erreur*/

                if(!typeAdresse){
                    $("#spanNotification").text("Veuillez saisir le type d'adresse pour l'ajouter");
                }else{
                     $("#spanNotification").text("");
                }
            }
        });
    });

</script>
<?php 

    require_once "../includes/init.php";
    require_once "../views/_en_tete.php";

    connexionRequise();    
    if($_SERVER["REQUEST_METHOD"]==="POST"){
        /* Nettoyage des données saisies par l'utilisateur */
        $typeTelephone = filter_input(INPUT_POST, "typeTelephone", FILTER_SANITIZE_SPECIAL_CHARS);

        /* Envoi de données au Serveur */
        $reponse = ajoutertypeTelephone($typeTelephone);
        if($reponse["success"]) header("location: type_tel.php");
    }

?>

<main style="margin-top: 10px;">
    <h3 class="frmTitre">AJOUTER</h3>
    <section class="tableMenuAjouter">
        <div class="nomTable">Ajout d'un type de téléphone</div>

        <div style="background-color: white; padding: 20px; border-radius: 0 0 5px 5px;">
            <form id="frmAjouter" action="" method="post">
                <table style="margin-top: 10px; padding: 10px; height: 100%; width: 100%; ">
                    <tr>
                        <th class="thGauche" style="width: 20%; white-space: nowrap;">Type de téléphone</th>
                        <td><input class="inputSeuleLigne" name="typeTelephone" id="inputTypeTelephone" type="text" style="width: 50%;"></td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <input id="btnSubmit" class="btn btnAjouter" type="button" value="Ajouter" style="margin-top: 10px;">
                            <span  id="spanNotification" class="lblChampsFormulaireAlterne"> </span>
                        </td>
                    </tr>
                </table>
            </form>
        </div>
    </section>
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
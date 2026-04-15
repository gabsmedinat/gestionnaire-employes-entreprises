<?php 

    require_once "../includes/init.php";
    require_once "../views/_en_tete.php";

    connexionRequise();    
    if($_SERVER["REQUEST_METHOD"]==="POST"){
        /* Nettoyage des données saisies par l'utilisateur */
        $tblNomEntreprise = filter_input(INPUT_POST, "nomEntreprise", FILTER_SANITIZE_SPECIAL_CHARS);
        $tblNotesEntreprise = filter_input(INPUT_POST,"notesEntreprise", FILTER_SANITIZE_SPECIAL_CHARS);

        /* Envoi de données au Serveur */
        $reponse = ajouterEntreprise($tblNomEntreprise, $tblNotesEntreprise);
        if($reponse["success"]) header("location: entreprises.php");
    }

?>

<main style="margin-top: 10px;">
    <h3 class="frmTitre">AJOUTER</h3>
    <section class="tableMenuAjouter">
        <div class="nomTable">Ajout d'une entreprise</div>

        <div style="background-color: white; padding: 20px; border-radius: 0 0 5px 5px;">
            <form id="frmAjouter" action="" method="post">
                <table style="margin-top: 10px; padding: 10px; height: 100%; width: 100%; ">
                    <tr>
                        <th class="thGauche" style="width: 20%; white-space: nowrap;">Nom de l'entreprise </th>
                        <td><input class="inputSeuleLigne" name="nomEntreprise" id="inputNomEntreprise" type="text" style="width: 50%;"></td>
                    </tr>
                    <tr>
                        <th class="thGauche">Notes de l'entreprise </th>
                        <td><input class="inputSeuleLigne" name="notesEntreprise" id="inputNotesEntreprise" type="text" style="width: 100%;"></td>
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
            let nomEntreprise = $("#inputNomEntreprise").val();
            let notesEntreprise = $("#inputNotesEntreprise").val();
            if(nomEntreprise != "" && notesEntreprise != ""){
                $("#frmAjouter").submit();
            }else{
                /* Indicateur visuel pour chaque input (ou selecteur) */
                (!nomEntreprise) ? $("#inputNomEntreprise").addClass("sErreur") : $("#inputNomEntreprise").removeClass("sErreur") ; 
                (!notesEntreprise) ? $("#inputNotesEntreprise").addClass("sErreur") : $("#inputNotesEntreprise").removeClass("sErreur") ; 

                /* Message d'erreur*/
                if(!nomEntreprise && !notesEntreprise){
                    $("#spanNotification").text("Vous ne pouvez pas ajouter une entreprise sans informations");
                }else if(!notesEntreprise){
                    $("#spanNotification").text("Veuillez ajouter des notes pour l'entreprise");
                }else if(nomEntreprise==""){
                    $("#spanNotification").text("Veuillez saisir le nom de l'entreprise");
                }
            }
        });
    });

</script>
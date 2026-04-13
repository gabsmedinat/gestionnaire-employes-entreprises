<?php
require_once "views/_en_tete.php";

    if($_SERVER["REQUEST_METHOD"] === "POST"){
        $courriel = filter_input(INPUT_POST, "courriel", FILTER_SANITIZE_SPECIAL_CHARS);
        $mdp = filter_input(INPUT_POST, "mdp", FILTER_SANITIZE_SPECIAL_CHARS);
        $mdpConfirmation = filter_input(INPUT_POST, "mdp_confirm", FILTER_SANITIZE_SPECIAL_CHARS);

        /* Première vérification après nettoyage des données */
        if($mdp === $mdpConfirmation){
            $resultat = inscription($courriel, $mdp); 
        } 


        if(!$resultat["success"]){
            $erreur = $resultat["message"];
        }else{
            $success = $resultat["message"];
        }
    }
?>

    <?php if($success): ?>
        <main class="mainConfirmation">
            <nav class="navGris">
                <h2>Projet 2 : Confirmation d'inscription</h2>
                <p>Par Gabriel Medina</p>
            </nav>
            <section class="sectionJaune" ><p>Inscription</p></section>
            <p class="txtConfirmation">Merci pour votre inscription. Vous pouvez maintenant vous connecter à l'application.</p>
        </main>                                 
    <?php else: ?>
        <main class="mainContact">
            <h3 class="frmTitre">Inscription</h3>
            <form action="" id="frmInscription" method="post" class="sFormulaire">
                <label >Email <span class="lblChampsFormulaireAlterne" id="lblCourrielInscription"></span></label>
                    <input class="inputSeuleLigne" type="email" name="courriel" id="frmCourriel" placeholder="Email">
                <label >Mot de passe <span class="lblChampsFormulaireAlterne" id="lblMDP"></span></label>
                    <input class="inputSeuleLigne" type="password" name="mdp" id="frmMDP" placeholder="Mot de passe" >
                <label >Confirmer mot de passe <span class="lblChampsFormulaireAlterne" id="lblConfirmationMDP"></span> </label> 
                    <input class="inputSeuleLigne" type="password" name="mdp_confirm" id="frmConfirmationMDP" placeholder="Mot de passe" >
                <input class="sBtnFormulaire" type="button" value="S'inscrire" id="btnSubmit">       
            </form>
        </main>
    <?php endif; ?>



<?php
    require_once "views/_pied_page.php";
?>
<script>
    $(document).ready(function(){
        
        let regexCourriel = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        $("#btnSubmit").click(function(){
            let strCourriel = $("#frmCourriel").val();
            let strMDP = $("#frmMDP").val();
            let strConfirmationMDP = $("#frmConfirmationMDP").val();

            if(strCourriel != "" && strMDP != "" && strConfirmationMDP != "" && strMDP === strConfirmationMDP){
                $("#frmCourriel").removeClass("sErreur");
                $("#frmMDP").removeClass("sErreur");
                $("#frmConfirmationMDP").removeClass("sErreur");
                $("#lblCourrielInscription").text("");
                $("#lblConfirmationMDP").text("");
                $("#lblMDP").text("");

                if(regexCourriel.test(strCourriel)){
                    $("#frmCourriel").removeClass("sErreur");
                    $("#frmInscription").submit();
                }else{
                    $("#frmCourriel").addClass("sErreur");
                    $("#lblCourrielInscription").text("Le format de saisie du courriel n'est pas correct (@courriel.com)");
                } 
                
            }else{    
                (!$("#frmCourriel").val()) ? $("#lblCourrielInscription").text("Veuillez saisir votre adresse courriel afin de vous inscrire"): $("#lblCourrielInscription").text("");
                (!$("#frmMDP").val()) ? $("#lblMDP").text("Veuillez créér un mot de passe afin de vous inscrire") : $("#lblMDP").text("");
                
                if(strMDP !== strConfirmationMDP){
                    $("#lblConfirmationMDP").text("Le mot de passe n'est pas le même dans les deux derniers champs");
                    $("#frmMDP").addClass("sErreur");          
                    $("#frmConfirmationMDP").addClass("sErreur");          
                }else{
                    if(!$("#frmConfirmationMDP").val()){
                        $("#frmConfirmationMDP").addClass("sErreur");
                        $("#lblConfirmationMDP").text("Veuillez confirmer votre mot de passe");
                    }else{
                        $("#frmMDP").removeClass("sErreur");                      
                        $("#frmConfirmationMDP").removeClass("sErreur");  
                        $("#lblConfirmationMDP").text("");
                    } 
                }
            }
        })
    });
</script>
<?php
    require_once "views/_en_tete.php";

    /* Si l'utilisateur s'est déjà connecté, le navigateur re-dirige l'utilisateur au menu d'utilisateur authentifié */
    if(binConnecte()) {
        header("location: ./session/entreprises.php");
    }

    if($_SERVER["REQUEST_METHOD"] === "POST"){
        $courriel = filter_input(INPUT_POST, "courriel", FILTER_SANITIZE_SPECIAL_CHARS);
        $mdp = filter_input(INPUT_POST, "mdp", FILTER_SANITIZE_SPECIAL_CHARS);
        
        /* Création d'un cookie (Seulement adresse courriel puisque je ne considére pas sécuritaire d'en faire un 'cookie' pour le mot de passe) 
        */
        $binSouvenir = isset($_POST["souvenir"]);
        if($binSouvenir){
            setcookie("seSouvenir","1",time()+604800,"/");          // Duration du cookie d'une semaine (604800 secondes)
            setcookie("courriel",$courriel,time()+604800,"/");      // Cookie de la donnée du courriel
        }else{
            setcookie("seSouvenir","",time()-3600,"/");
            setcookie("courriel",$courriel,time()-3600,"/");
        }

        $resultat = authentifier($courriel, $mdp);
    }

?>
 
    <main class="mainContact">
        <h3 class="frmTitre">Connexion</h3>
        <form action="" id="frmConnexion" method="post" class="sFormulaire">
        <label >Email <span class="lblChampsFormulaireAlterne" id="lblCourrielConnexion" ></span></label>
            <input class="inputSeuleLigne" id="frmCourriel" type="email" name="courriel" value="<?php echo (isset($_COOKIE["seSouvenir"])&& isset($_COOKIE["courriel"]) && $_COOKIE["seSouvenir"]=="1") ? $_COOKIE["courriel"] : "" ; ?>">
        <label >Mot de passe <span class="lblChampsFormulaireAlterne" id="lblMDP"></span> </label>
            <input class="inputSeuleLigne" id="frmMDP" type="password" name="mdp" >
        <label ><input type="checkbox" name="souvenir" id="checkboxSeSouvenir" <?php echo (isset($_COOKIE["seSouvenir"]) && $_COOKIE["seSouvenir"]=="1") ? "checked" : ""; ?>> Se souvenir de moi</label>
        <input class="sBtnFormulaire" type="button" value="Connexion" id="btnSubmit">       
        </form>
    </main>


<?php
    require_once "views/_pied_page.php";
?>
<script>
    $(document).ready(function(){
        let regexCourriel = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;       

        $("#btnSubmit").click(function(){
            let strCourriel = $("#frmCourriel").val();
            let strMDP = $("#frmMDP").val();

            if(strCourriel != "" && strMDP != "") {
                $("#lblMDP").text("");
                (regexCourriel.test(strCourriel)) ? $("#frmConnexion").submit() : $("#lblCourrielConnexion").text("Le format de saisie du courriel n'est pas correct (@courriel.com)");

            }else{
                if(!$("#frmCourriel").val()){
                    $("#frmCourriel").addClass("sErreur");
                    $("#lblCourrielConnexion").text("Veuillez écrire votre adresse courriel");
                }else{
                    $("#frmCourriel").removeClass("sErreur");
                    $("#lblCourrielConnexion").text("");
                } 
                
                if(!$("#frmMDP").val()){
                    $("#frmMDP").addClass("sErreur");
                    $("#lblMDP").text("Veuillez saisir votre mot de passe afin de vous connecter");
                }else{
                    $("#frmMDP").removeClass("sErreur");
                    $("#lblMDP").text("");
                } 
            }
        })
    });
</script>
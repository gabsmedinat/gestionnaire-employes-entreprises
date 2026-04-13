<?php
require_once "views/_en_tete.php";

// ACTION: Requete à base de données:
    // Acquérir valeurs des formulaires par les identifiants de champ (name): nom, email, corpsMessage
    
    if($_SERVER["REQUEST_METHOD"] === "POST"){
        $nom = filter_input(INPUT_POST, "nom", FILTER_SANITIZE_SPECIAL_CHARS);
        $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_SPECIAL_CHARS);
        $corpsMessage = filter_input(INPUT_POST, "corpsMessage", FILTER_SANITIZE_SPECIAL_CHARS);

        $resultat = envoyerMessage($nom,$email,$corpsMessage);

        if(!$resultat["success"]){
            $erreur = $resultat["message"];
        }else{
            $success = $resultat["message"];
        }
    }

?>
    <?php if ($success): ?>
        <main class="mainConfirmation">
        <nav class="navGris">
            <h2>Projet 2 : Confirmation de la réception de message</h2>
            <p>Par Gabriel Medina</p>
        </nav>
        <section class="sectionJaune" ><p>contact</p></section>
        <p class="txtConfirmation">Merci pour votre message. Vous allez recevoir une réponse à votre message très bientôt.</p>
    </main>
        
    <?php else: ?>
        <main class="mainContact">
            <h3 class="frmTitre">Entrer en contact</h3>
            <form action="" method="post" class="sFormulaire" id="formulaire">
                <div class="file-inputs">
                    <div class="conteneurChamp">
                        <label for="" id="lblNom" class="lblChampsFormulaire"></label>
                        <input class="inputSeuleLigne" type="text" name="nom" id="frmNom" placeholder="Nom">
                    </div>
                    <div class="conteneurChamp">
                        <label for="" id="lblCourriel" class="lblChampsFormulaire"></label>
                        <input class="inputSeuleLigne" type="email" name="email" id="frmCourriel" placeholder="Email">
                    </div>
                </div>
                <div class="conteneurChamp">    
                    <label for="" id="lblMessage" class="lblChampsFormulaire"></label>
                    <textarea id="frmMessage" name="corpsMessage" placeholder="Entrez votre message "></textarea>
                </div>
                <input class="sBtnFormulaire" type="button" value="Envoyer" id="btnSubmit">       
            </form>
        </main>
    <?php endif; ?>


<?php
    require_once "views/_pied_page.php";
?>
<script>
    // ACTION: Afficher soit le formulaire / soit la confirmation de message envoyé 
    $(document).ready(function(){
        let regexCourriel = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        $("#btnSubmit").click(function(){
            // Savoir si strNom, strEmail et strTextArea ne sont pas vides:
            let strNom = $("#frmNom").val();
            let strEmail = $("#frmCourriel").val();
            let strTextArea = $("#frmMessage").val();

            if(strNom != "" && strEmail != "" && strTextArea != ""){
                $("#lblNom").text("");
                $("#lblCourriel").text("");   
                $("#lblMessage").text("");       
                $("#frmNom").removeClass("sErreur");
                $("#frmCourriel").removeClass("sErreur");
                $("#frmMessage").removeClass("sErreur");                      
                if(regexCourriel.test(strEmail)){
                    $("#frmCourriel").removeClass("sErreur");
                    $("#formulaire").submit();   
                }else{
                    $("#lblCourriel").text("Le format de saisie du courriel n'est pas correct");
                } 
                
            }else{


                if($("#frmNom").val()){
                    $("#lblNom").text("");
                    $("#frmNom").removeClass("sErreur");
                }else{
                    $("#lblNom").text("Veuillez fournir votre nom");
                    $("#frmNom").addClass("sErreur");
                }

                if($("#frmCourriel").val()){
                    $("#lblCourriel").text("");
                    $("#frmCourriel").removeClass("sErreur");
                }else{
                    $("#frmCourriel").addClass("sErreur");
                    $("#lblCourriel").text("Veuillez fournir votre adresse courriel");
                }

                if($("#frmMessage").val()){
                    $("#lblMessage").text("");
                    $("#frmMessage").removeClass("sErreur"); 
                }else{
                    $("#frmMessage").addClass("sErreur"); 
                    $("#lblMessage").text("Veuillez saisir un message");
                }
            }
        });
    });

    

</script>

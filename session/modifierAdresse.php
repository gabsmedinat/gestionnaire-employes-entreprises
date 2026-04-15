<?php 

    require_once "../includes/init.php";
    require_once "../views/_en_tete.php";

    connexionRequise();    
    $listeEntreprises = obtenirDonnees("entreprise_entreprise");
    $listeTypesAdresse = obtenirDonnees("entreprise_addresstype");

    $idObjet = $_GET["id"];

    $donneesActuelles = obtenirDonneesObjet("entreprise_address", "AddressID", $idObjet);


    $paysChoisi = "";
    $listeTerritoires = [
    [
        "Alabama", "Alaska", "Arizona", "Arkansas", "California",
        "Colorado", "Connecticut", "Delaware", "Florida", "Georgia",
        "Hawaii", "Idaho", "Illinois", "Indiana", "Iowa",
        "Kansas", "Kentucky", "Louisiana", "Maine", "Maryland",
        "Massachusetts", "Michigan", "Minnesota", "Mississippi", "Missouri",
        "Montana", "Nebraska", "Nevada", "New Hampshire", "New Jersey",
        "New Mexico", "New York", "North Carolina", "North Dakota", "Ohio",
        "Oklahoma", "Oregon", "Pennsylvania", "Rhode Island", "South Carolina",
        "South Dakota", "Tennessee", "Texas", "Utah", "Vermont",
        "Virginia", "Washington", "West Virginia", "Wisconsin", "Wyoming"
    ],
    [
        "Alberta", "British Columbia", "Manitoba", "New Brunswick",
        "Newfoundland and Labrador", "Nova Scotia", "Ontario",
        "Prince Edward Island", "Québec", "Saskatchewan",
        "Northwest Territories", "Nunavut", "Yukon"
    ]
];

    if($_SERVER["REQUEST_METHOD"]==="POST"){
        /* Nettoyage des données saisies par l'utilisateur */
        $entrepriseID = intval(filter_input(INPUT_POST, "nomEntreprise", FILTER_SANITIZE_SPECIAL_CHARS));
        $typeAdresseID = intval(filter_input(INPUT_POST,"typeAdresse", FILTER_SANITIZE_SPECIAL_CHARS));
        $adrLigne1 = filter_input(INPUT_POST,"adrLigne1", FILTER_SANITIZE_SPECIAL_CHARS);
        $adrLigne2 = filter_input(INPUT_POST,"adrLigne2", FILTER_SANITIZE_SPECIAL_CHARS);
        $ville = filter_input(INPUT_POST,"ville",FILTER_SANITIZE_SPECIAL_CHARS);
        $pays = filter_input(INPUT_POST,"pays",FILTER_SANITIZE_SPECIAL_CHARS);
        $province = filter_input(INPUT_POST,"province",FILTER_SANITIZE_SPECIAL_CHARS);
        $codePostal = filter_input(INPUT_POST,"codePostal",FILTER_SANITIZE_SPECIAL_CHARS);
        $siteWeb = filter_input(INPUT_POST, "website", FILTER_SANITIZE_SPECIAL_CHARS);
        
        /* Envoi de données au Serveur */
        $reponse = modifierAdresse($entrepriseID, $typeAdresseID, $adrLigne1, $adrLigne2, $ville, $pays, $province, $codePostal, $siteWeb, $idObjet);
        if($reponse["success"]) header("location: adresse.php");
    }

?>

<main style="margin-top: 10px;">
    <h3 class="frmTitre">MODIFIER</h3>
    <section class="tableMenuModifier">
        <div class="nomTable">Modifier une adresse</div>

        <div style="background-color: white; padding: 20px; border-radius: 0 0 5px 5px;">
            <form id="frmAjouter" action="" method="post">
                <table style="margin-top: 10px; padding: 10px; height: 100%; width: 100%; ">
                    <tr > 
                        <th class="thGauche" style="width: 20%; white-space: nowrap; padding: 8px 0;">Nom de l'entreprise </th>
                        <td style="width: 100% ">
                            <select class="inputSeuleLigne" style="width: 50%;" name="nomEntreprise" id="ddlNomEntreprise">
                                    <option value="">Choisir une entreprise</option>
                                <?php foreach($listeEntreprises as $entreprise){ ?>
                                    <option <?php echo ($entreprise['EntrepriseName'] == $donneesActuelles[0]["EntrepriseName"] ) ? 'selected':''; ?> value="<?php echo $entreprise['EntrepriseID'] ?>"><?php echo $entreprise['EntrepriseName'];?></option>;
                                <?php } ?>
                            </select>
                        </td>
                    </tr>
                    <tr >
                        <th style="padding: 8px 0;"  class="thGauche">Type d'adresse</th>
                        <td style="width: 100% ">
                            <select class="inputSeuleLigne" style="width: 50%;" name="typeAdresse" id="ddlTypeAdresse">
                                <option value="">Choisir un type d'adresse</option>
                                <?php foreach($listeTypesAdresse as $typeAdresse){ ?>
                                    <option <?php echo ($typeAdresse['AddressType'] == $donneesActuelles[0]["AddressType"] ) ? 'selected':''; ?> value="<?php echo $typeAdresse['AddressTypeID'] ?>"><?php echo $typeAdresse['AddressType'];?></option>;
                                <?php } ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th style="padding: 8px 0;" class="thGauche">Adresse Ligne 1</th>
                        <td><input class="inputSeuleLigne" name="adrLigne1" id="inputAdrLigne1" type="text" value="<?php echo $donneesActuelles[0]["AddressLine1"]; ?>" style="width: 50%;"></td>
                    </tr>
                    <tr>
                        <th style="padding: 8px 0;" class="thGauche">Adresse Ligne 2</th>
                        <td><input class="inputSeuleLigne" name="adrLigne2" id="inputAdrLigne2" type="text" value="<?php echo $donneesActuelles[0]["AddressLine2"]; ?>" style="width: 50%;"></td>
                    </tr>
                    <tr>
                        <th style="padding: 8px 0;" class="thGauche">Ville</th>
                        <td><input class="inputSeuleLigne" name="ville" id="inputVille" type="text" value="<?php echo $donneesActuelles[0]["City"]; ?>" style="width: 50%;"></td>
                    </tr>
                    <tr>
                        <th style="padding: 8px 0;" class="thGauche">Pays</th>
                        <td>
                            <select class="inputSeuleLigne"  name="pays" id="ddlPays" style="width: 50%">
                                <option value="">Choisir un pays</option>
                                <option <?php echo ($donneesActuelles[0]["Country"] == "États-Unis" ) ? 'selected':''; ?> value="États-Unis">États-Unis</option>
                                <option <?php echo ($donneesActuelles[0]["Country"] == "Canada" ) ? 'selected':''; ?> value="Canada">Canadá</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th style="padding: 8px 0;" class="thGauche">Province</th>
                        <td>
                            <select class="inputSeuleLigne" name="province" id="ddlProvince" style="width: 50%">
                                <option value="">Choisir une province</option>
                                <?php $j=1; ?>
                                <?php for($i = 0; $i < count($listeTerritoires); $i++){ 
                                    foreach($listeTerritoires[$i] as $territoire) {?>
                                        <option <?php echo ($donneesActuelles[0]["Province"] == $territoire ) ? 'selected':''; ?> class="<?php echo ($i == 0) ? "optUSA" : "optCanada"; ?>" value="<?php echo $territoire; ?>"><?php echo $territoire;?></option>
                                <?php $j++;}
        
                                }?>
                            </select>
                        </td>
                    </tr>     
                    <tr>
                        <th style="padding: 8px 0;" class="thGauche">Code Postal</th>
                        <td><input class="inputSeuleLigne" name="codePostal" id="inputCodePostal" type="text" value="<?php echo $donneesActuelles[0]["PostalCode"]; ?>" style="width: 50%;"></td>
                    </tr>      
                    <tr>
                        <th style="padding: 8px 0;" class="thGauche">Site Web</th>
                        <td><input class="inputSeuleLigne" name="website" id="inputWebsite" type="text" value="<?php echo $donneesActuelles[0]["WebSiteURL"]; ?>" style="width: 50%;"></td>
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
</main>
<a  class="lien-retour" href="adresse.php">Retour à la liste</a>

<?php 
    require_once "../views/_pied_page.php";
?>
<script>
    /* Vérification des données saisies par l'utilisateur avant de soumettre le formulaire*/
    $(document).ready(function(){
        let regexURL = /^www\.[^\s]+\.[^\s]+$/;

        $("#ddlPays").on("click",function(){
            console.log($("#ddlPays").val());
        })

        $("#btnSubmit").click(function(){
            let nomEntreprise = $("#ddlNomEntreprise").val();
            let typeAdresse = $("#ddlTypeAdresse").val();
            let addrLine1 = $("#inputAdrLigne1").val();
            let addrLine2 = $("#inputAdrLigne2").val();
            let ville = $("#inputVille").val();
            let pays = $("#ddlPays").val();
            let province = $("#ddlProvince").val();
            let codePostal = $("#inputCodePostal").val();
            let siteWeb = $("#inputWebsite").val();

            if(nomEntreprise != "" && typeAdresse != "" && addrLine1 != "" && addrLine2 != "" && ville != "" && pays != "" && province != "" && codePostal != "" && siteWeb !=""){
                if(regexURL.test(siteWeb)){
                    $("#inputWebsite").removeClass("sErreur");
                    $("#frmAjouter").submit();
                }else{
                    $("#spanNotification").text("Format du courriel: www.domaine.extension où extension: com, es, hn, ca, qc.ca, etc    ");
                    $("#inputWebsite").addClass("sErreur");
                }
            }else{
                /* Indicateur visuel pour chaque input (ou selecteur) */
                (!nomEntreprise) ? $("#ddlNomEntreprise").addClass("sErreur") : $("#ddlNomEntreprise").removeClass("sErreur") ; 
                (!typeAdresse) ? $("#ddlTypeAdresse").addClass("sErreur") : $("#ddlTypeAdresse").removeClass("sErreur") ; 
                (!addrLine1) ? $("#inputAdrLigne1").addClass("sErreur") : $("#inputAdrLigne1").removeClass("sErreur") ; 
                (!addrLine2) ? $("#inputAdrLigne2").addClass("sErreur") : $("#inputAdrLigne2").removeClass("sErreur") ; 
                (!ville) ? $("#inputVille").addClass("sErreur") : $("#inputVille").removeClass("sErreur") ; 
                (!pays) ? $("#ddlPays").addClass("sErreur") : $("#ddlPays").removeClass("sErreur") ;                 
                (!province) ? $("#ddlProvince").addClass("sErreur") : $("#ddlProvince").removeClass("sErreur") ; 
                (!codePostal)  ? $("#inputCodePostal").addClass("sErreur") : $("#inputCodePostal").removeClass("sErreur") ; 
                (!siteWeb)  ? $("#inputWebsite").addClass("sErreur") : $("#inputWebsite").removeClass("sErreur") ; 

                /* Message d'erreur avec "HINT" pour créér une table "Entreprise" avant de remplir ce formulaire */

                $("#spanNotification").text("Veuillez remplir le formulaire au complet. Si Nom Entreprise ou Type Adresse vide, il faut en créer davantage");
            }
        });



        /* Affichage du territoire (Province ou Etat) selon choix du pays */
        $(".optUSA").hide();
        $(".optCanada").hide();        
        $("#ddlPays").on("change", function(){
            if($("#ddlPays").val() == "États-Unis"){
                $(".optUSA").show();
                $(".optCanada").hide();
            }
            if($("#ddlPays").val() == "Canada"){
                $(".optUSA").hide();
                $(".optCanada").show();
            }
            if(!$("#ddlPays").val()){
                $(".optUSA").hide();
                $(".optCanada").hide();
            }
        });
    });

</script>
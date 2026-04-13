<?php 

    /*--------------------------------------------------------------------------------------------------------------------------------
    |   function 
    |--------------------------------------------------------------------------------------------------------------------------------- */
    /* Fonction utilisée que pour le fichier contact.php */
    function envoyerMessage($nom, $email, $message, $nomTable = "contact_message"){
        global $db;                 // J'accède à la classe base de données
        $pdo = $db->pdo;            // Accès au PHP Database Object (pdo) que j'ai créé comme une variable publique dans ma classe database
        
        $messageSuccess = "Réussite";                   // Reponse au traitement qui sera retourné à la fin   
        $messageErreur = "Une erreur est survenue :";

        /* Une première vérification avant de traiter les données */
        if(empty($nom) || empty($email) || empty($message)){
            return;
        }
        
        // Création de la requete
        $colonnes = "Nom, Email, Message";                                  // Nom de colonnes où on saisira les données
        $valeurs = ":Nom, :Email, :Message";                                // Variables qui seront associées aux arguments de la fonction
        $requete = "INSERT INTO $nomTable ($colonnes) VALUES ($valeurs)";

        try{
            $stmt = $pdo->prepare($requete);
            $stmt->execute(
                    [
                    /* Rappel (clé => valeur si c'est une table)
                       ou "Nom de table" => "Nom à affecter" */
                        "Nom"=>$nom,
                        "Email"=>$email,
                        "Message"=>$message
                    ]
                );
            return [
                "message" => $messageSuccess,
                "requete" => $requete,
                "success" => true
                   ];
        }catch(PDOException $e){
            echo "<h4>" . $messageErreur . $e->getMessage() . "</h4>";
            return [
                "message" => $messageErreur,
                "requete" => $requete,
                "success" => false
            ];
        }
    }

    /*--------------------------------------------------------------------------------------------------------------------------------
    |   function 
    |--------------------------------------------------------------------------------------------------------------------------------- */
    function inscription($courriel, $mdp, $nomTable = "user"){
        global $db;
        $pdo = $db->pdo;

        $messageSuccess = "Réussite";                   // Reponse au traitement qui sera retourné à la fin   
        $messageErreur = "Une erreur est survenue :";
        $messageUtilisateurExiste = "Un compte utilisateur existe déjà avec le courriel $courriel. Veuillez vous connecter.";

        if(empty($courriel) || empty($mdp)){
            return;
        }
        $colonnes = "email, password";
        $valeurs = ":Email, :Password";

        $requete = "INSERT INTO $nomTable ($colonnes) VALUES ($valeurs)";


        $binUtilisateur = chercherUtilisateur($courriel, $mdp);
        if($binUtilisateur){
            echo "<h4 class='alert'`>" . $messageUtilisateurExiste . "</h4>";
            return [
                "message" => $messageUtilisateurExiste,
                "requete" => $requete,
                "success" => false
            ];   
        }

        /* Sécurisation du Mot de Passe */
        $mdpHash = password_hash($mdp, PASSWORD_DEFAULT);
        try{
            $stmt=$pdo->prepare($requete);
            $stmt->execute([
                "Email"=>$courriel,
                "Password"=>$mdpHash    
            ]);
            return[
                "message" => $messageSuccess,
                "requete" => $requete,
                "success" => true
                ];
        }catch(PDOException $erreur){
            echo "<h4>" . $messageErreur . $e->getMessage() . "</h4>";
            return [
                "message" => $messageErreur,
                "requete" => $requete,
                "success" => false
            ];             
        }
    }

    /*--------------------------------------------------------------------------------------------------------------------------------
    |   function 
    |--------------------------------------------------------------------------------------------------------------------------------- */
    function chercherUtilisateur($courriel, $mdp, $nomTable = "user"){
        global $db;
        $pdo = $db -> pdo;

        if(empty($courriel) || empty($mdp)){
            return;
        }

        $champ = "email";
        $requete = "SELECT * FROM $nomTable WHERE $champ = ?";
        
        /* Préparation et vérification de la requete */
        $stmt = $pdo->prepare($requete);
        $stmt->execute([$courriel]);

        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

        return $utilisateur;
    }

    /*--------------------------------------------------------------------------------------------------------------------------------
    |   function 
    |--------------------------------------------------------------------------------------------------------------------------------- */
    function obtenirDonnees($nomTable){
        global $db;

        $pdo = $db -> pdo;

        // $messageSuccess = "Réussite";                   // Reponse au traitement qui sera retourné à la fin   
        // $messageErreur = "Une erreur est survenue :";

        $requete = "";
        switch($nomTable){
            case "entreprise_address":
                $requete =  "SELECT A.AddressID, B.EntrepriseName, A.AddressLine1, A.AddressLine2, A.City, A.Province, A.Country, A.PostalCode, A.WebSiteURL, A.ModifiedDate, C.AddressType
                            FROM entreprise_address AS A
                            INNER JOIN entreprise_entreprise AS B ON A.EntrepriseID = B.EntrepriseID
                            INNER JOIN entreprise_addressType AS C ON A.AddressTypeID = C.AddressTypeID";
            break;

            case "employee_employee":
                $requete = "SELECT A.EmployeeID, B.EntrepriseName, A.FirstName, A.MiddleName, A.LastName, A.Gender, A.EmailAddress, A.Titre, A.Department, A.ModifiedDate
                            FROM $nomTable AS A
                            INNER JOIN entreprise_entreprise AS B ON A.EntrepriseID=B.EntrepriseID";
                break;

            case "employee_phonenumber":
                $requete = "SELECT A.EmployeeID, A.PhoneNumberID, B.FirstName, B.LastName, A.PhoneNumber, C.PhoneNumberType, A.ModifiedDate
                            FROM $nomTable AS A
                            INNER JOIN employee_employee As B ON A.EmployeeID=B.EMployeeID
                            INNER JOIN employee_phonenumbertype AS C ON A.PhoneNumberTypeID=C.PhoneNumberTypeID";
                break;
            default:
                $requete = "SELECT * FROM $nomTable";
                break;
        }

        $stmt = $pdo->query($requete);

        $listeEntreprises = $stmt->fetchAll();

        return $listeEntreprises;
    }

    /*--------------------------------------------------------------------------------------------------------------------------------
    |   function 
    |--------------------------------------------------------------------------------------------------------------------------------- */
    function obtenirDonneesObjet($nomTable, $idTable, $idObjet){
        global $db;

        $pdo = $db -> pdo;

        // $messageSuccess = "Réussite";                   // Reponse au traitement qui sera retourné à la fin   
        // $messageErreur = "Une erreur est survenue :";

        $requete = "";
        switch($nomTable){
            case "entreprise_address":
                $requete =  "SELECT A.AddressID, B.EntrepriseName, A.AddressLine1, A.AddressLine2, A.City, A.Province, A.Country, A.PostalCode, A.WebSiteURL, A.ModifiedDate, C.AddressType
                            FROM entreprise_address AS A
                            INNER JOIN entreprise_entreprise AS B ON A.EntrepriseID = B.EntrepriseID
                            INNER JOIN entreprise_addressType AS C ON A.AddressTypeID = C.AddressTypeID
                            WHERE $idTable = $idObjet";
            break;

            case "employee_employee":
                $requete = "SELECT A.EmployeeID, B.EntrepriseName, A.FirstName, A.MiddleName, A.LastName, A.Gender, A.EmailAddress, A.Titre, A.Department, A.ModifiedDate
                            FROM $nomTable AS A
                            INNER JOIN entreprise_entreprise AS B ON A.EntrepriseID=B.EntrepriseID
                            WHERE $idTable = $idObjet";
                break;

            case "employee_phonenumber":
                $requete = "SELECT A.EmployeeID, A.PhoneNumberID, B.FirstName, B.LastName, A.PhoneNumber, C.PhoneNumberType, A.ModifiedDate
                            FROM $nomTable AS A
                            INNER JOIN employee_employee As B ON A.EmployeeID=B.EMployeeID
                            INNER JOIN employee_phonenumbertype AS C ON A.PhoneNumberTypeID=C.PhoneNumberTypeID
                            WHERE $idTable = $idObjet";
                break;
            default:
                $requete = "SELECT * FROM $nomTable WHERE $idTable = $idObjet";
                break;
        }

        $stmt = $pdo->query($requete);

        $listeEntreprises = $stmt->fetchAll();

        return $listeEntreprises;
    }    

    /*--------------------------------------------------------------------------------------------------------------------------------
    |   function 
    |--------------------------------------------------------------------------------------------------------------------------------- */
    function ajouterEntreprise($nomEntreprise, $notesEntreprise, $nomTable="entreprise_entreprise"){
        global $db;
        $pdo = $db -> pdo;
        
        $messageSuccess = "Réussite";                   // Reponse au traitement qui sera retourné à la fin   
        $messageErreur = "Une erreur est survenue :";
        
        if(empty($nomEntreprise) || empty($notesEntreprise)){
            return;
        }

        /* Note pour étudier: 
            Les valeurs des $colonnes doivent être identiques aux clés dans l'execution de la requete $stmt ->([  clé => valeur])
        */
        $colonnes = "EntrepriseName, EntrepriseNote, DateInscrit, DateMod";
        $valeurs = ":EntrepriseName, :EntrepriseNote, :DateInscrit, :DateMod";

        $aujourdhui = date("Y-m-d H:i:s");
        $derniereMod = "";

        $requete = "INSERT INTO $nomTable ($colonnes) VALUES ($valeurs)";

        try{
            $stmt = $pdo->prepare($requete);
            $stmt -> execute([
                "EntrepriseName"=>$nomEntreprise,
                "EntrepriseNote"=>$notesEntreprise,
                "DateInscrit"=>$aujourdhui,
                "DateMod"=>$derniereMod
            ]);
            return[
                "message" => $messageSuccess,
                "requete" => $requete,
                "success" => true
            ];          
        }catch(PDOException $erreur){
            echo "<h4>" . $messageErreur . $erreur->getMessage() . "</h4>";
           return[
                "message" => $messageErreur,
                "requete" => $requete,
                "success" => false
            ];
            
        }
    }

    /*--------------------------------------------------------------------------------------------------------------------------------
    |   function 
    |--------------------------------------------------------------------------------------------------------------------------------- */
    function modifierEntreprise($nomEntreprise, $notesEntreprise, $idObjet, $nomTable="entreprise_entreprise"){
        global $db;
        $pdo = $db -> pdo;
        
        $messageSuccess = "Réussite";                   // Reponse au traitement qui sera retourné à la fin   
        $messageErreur = "Une erreur est survenue :";
        
        if(empty($nomEntreprise) || empty($notesEntreprise) || empty($idObjet)){
            return;
        }

        $aujourdhui = date("Y-m-d H:i:s");
        $IDEntreprise = intval($idObjet);

        $requete = "UPDATE $nomTable 
        SET `EntrepriseName`=:EntrepriseName, `EntrepriseNote`=:EntrepriseNote, `DateMod`=:DateMod
        WHERE `EntrepriseID`= :EntrepriseID ";

        try{
            $stmt = $pdo->prepare($requete);
            $stmt -> execute([               
                "EntrepriseName"=>$nomEntreprise,
                "EntrepriseNote"=>$notesEntreprise,
                "DateMod"=>$aujourdhui,
                "EntrepriseID"=>$IDEntreprise                
            ]);
            return[
                "message" => $messageSuccess,
                "requete" => $requete,
                "success" => true
            ];          
        }catch(PDOException $erreur){
            echo "<h4>" . $messageErreur . $erreur->getMessage() . "</h4>";
           return[
                "message" => $messageErreur,
                "requete" => $requete,
                "success" => false
            ];
            
        }
    }

    /*--------------------------------------------------------------------------------------------------------------------------------
    |   function 
    |--------------------------------------------------------------------------------------------------------------------------------- */
    function ajouterTypeAdresse($typeAdresse, $nomTable="entreprise_addressType"){
        global $db;
        $pdo = $db -> pdo;
        
        $messageSuccess = "Réussite";                   // Reponse au traitement qui sera retourné à la fin   
        $messageErreur = "Une erreur est survenue :";
        
        if(empty($typeAdresse)){
            return;
        }

        /* Note pour étudier: 
            Les valeurs des $colonnes doivent être identiques aux clés dans l'execution de la requete $stmt ->([  clé => valeur])
        */
        $colonnes = "AddressType,ModifiedDate";
        $valeurs = ":AddressType, :ModifiedDate";

        $derniereMod = "";

        $requete = "INSERT INTO $nomTable ($colonnes) VALUES ($valeurs)";

        try{
            $stmt = $pdo->prepare($requete);
            $stmt -> execute([
                "AddressType"=>$typeAdresse,
                "ModifiedDate"=>$derniereMod
            ]);
            return[
                "message" => $messageSuccess,
                "requete" => $requete,
                "success" => true
            ];          
        }catch(PDOException $erreur){
            echo "<h4>" . $messageErreur . $erreur->getMessage() . "</h4>";
           return[
                "message" => $messageErreur,
                "requete" => $requete,
                "success" => false
            ];
            
        }
    }

    /*--------------------------------------------------------------------------------------------------------------------------------
    |   function 
    |--------------------------------------------------------------------------------------------------------------------------------- */
    function modifierTypeAdresse($typeAdresse, $idObjet, $nomTable="entreprise_addresstype"){
        global $db;
        $pdo = $db -> pdo;
        
        $messageSuccess = "Réussite";                   // Reponse au traitement qui sera retourné à la fin   
        $messageErreur = "Une erreur est survenue :";
        
        if(empty($typeAdresse) || empty($idObjet)){
            return;
        }

        $aujourdhui = date("Y-m-d H:i:s");
        $IDTypeAdresse = intval($idObjet);

        $requete = "UPDATE $nomTable 
        SET `AddressType`=:AddressType, `ModifiedDate`=:ModifiedDate
        WHERE `AddressTypeID`= :AddressTypeID ";

        try{
            $stmt = $pdo->prepare($requete);
            $stmt -> execute([               
                "AddressType"=>$typeAdresse,
                "ModifiedDate"=>$aujourdhui,
                "AddressTypeID"=>$IDTypeAdresse                
            ]);
            return[
                "message" => $messageSuccess,
                "requete" => $requete,
                "success" => true
            ];          
        }catch(PDOException $erreur){
            echo "<h4>" . $messageErreur . $erreur->getMessage() . "</h4>";
           return[
                "message" => $messageErreur,
                "requete" => $requete,
                "success" => false
            ];
            
        }
    }    

    /*--------------------------------------------------------------------------------------------------------------------------------
    |   function 
    |--------------------------------------------------------------------------------------------------------------------------------- */
    function ajouterAdresse($entrepriseID, $typeAdresseID, $adrLigne1, $adrLigne2, $ville, $pays, $province, $codePostal, $siteWeb, $nomTable="entreprise_address"){
        global $db;
        $pdo = $db -> pdo;
        
        $messageSuccess = "Réussite";                   // Reponse au traitement qui sera retourné à la fin   
        $messageErreur = "Une erreur est survenue :";
        
        if(empty($entrepriseID) || empty($typeAdresseID) ||  empty($adrLigne1) || empty($adrLigne2) || empty($ville) || empty($pays) || empty($province) || empty($codePostal) || empty($siteWeb) ){
            return;
        }

        /* Note pour étudier: 
            Les valeurs des $colonnes doivent être identiques aux clés dans l'execution de la requete $stmt ->([  clé => valeur])
        */
        $colonnes = "EntrepriseID, AddressTypeID, AddressLine1, AddressLine2, City, Province, Country, PostalCode, WebSiteURL, ModifiedDate";
        $valeurs = ":EntrepriseID, :AddressTypeID, :AddressLine1, :AddressLine2, :City, :Province, :Country, :PostalCode, :WebSiteURL, :ModifiedDate";

        
        $derniereMod = "";

        $requete = "INSERT INTO $nomTable ($colonnes) VALUES ($valeurs)";

        try{
            $stmt = $pdo->prepare($requete);
            $stmt -> execute([
                "EntrepriseID"=>$entrepriseID,
                "AddressTypeID"=>$typeAdresseID,                
                "AddressLine1"=>$adrLigne1,
                "AddressLine2"=>$adrLigne2,
                "City"=>$ville,
                "Province"=>$province,
                "Country"=>$pays,
                "PostalCode"=>$codePostal,
                "WebSiteURL"=>$siteWeb,
                "ModifiedDate"=>$derniereMod
            ]);
            return[
                "message" => $messageSuccess,
                "requete" => $requete,
                "success" => true
            ];          
        }catch(PDOException $erreur){
            echo "<h4>" . $messageErreur . $erreur->getMessage() . "</h4>";
           return[
                "message" => $messageErreur,
                "requete" => $requete,
                "success" => false
            ];
            
        }
    }

    /*--------------------------------------------------------------------------------------------------------------------------------
    |   function 
    |--------------------------------------------------------------------------------------------------------------------------------- */
    function modifierAdresse($entrepriseID, $typeAdresseID, $adrLigne1, $adrLigne2, $ville, $pays, $province, $codePostal, $siteWeb, $idObjet, $nomTable="entreprise_address"){
        global $db;
        $pdo = $db -> pdo;
        
        $messageSuccess = "Réussite";                   // Reponse au traitement qui sera retourné à la fin   
        $messageErreur = "Une erreur est survenue :";
        
        if(empty($entrepriseID) || empty($typeAdresseID) ||  empty($adrLigne1) || empty($adrLigne2) || empty($ville) || empty($pays) || empty($province) || empty($codePostal) || empty($siteWeb) ){
            return;
        }

        $aujourdhui = date("Y-m-d H:i:s");
        $IDAdresse = intval($idObjet);

        $requete = "UPDATE $nomTable 
        SET `EntrepriseID`=:EntrepriseID,`AddressTypeID`=:AddressTypeID,`AddressLine1`=:AddressLine1,`AddressLine2`=:AddressLine2,
            `City`=:City,`Province`=:Province,`Country`=:Country,`PostalCode`=:PostalCode,
            `WebSiteURL`=:WebSiteURL, `ModifiedDate`=:ModifiedDate
        WHERE `AddressID`= :AddressID ";

        try{
            $stmt = $pdo->prepare($requete);
            $stmt -> execute([               
                "EntrepriseID"=>$entrepriseID,
                "AddressTypeID"=>$typeAdresseID,                
                "AddressLine1"=>$adrLigne1,
                "AddressLine2"=>$adrLigne2,
                "City"=>$ville,
                "Province"=>$province,
                "Country"=>$pays,
                "PostalCode"=>$codePostal,
                "WebSiteURL"=>$siteWeb,
                "ModifiedDate"=>$aujourdhui,
                "AddressID"=>$IDAdresse             
            ]);
            return[
                "message" => $messageSuccess,
                "requete" => $requete,
                "success" => true
            ];          
        }catch(PDOException $erreur){
            echo "<h4>" . $messageErreur . $erreur->getMessage() . "</h4>";
           return[
                "message" => $messageErreur,
                "requete" => $requete,
                "success" => false
            ];
            
        }
    }    


    /*--------------------------------------------------------------------------------------------------------------------------------
    |   function 
    |--------------------------------------------------------------------------------------------------------------------------------- */
    function ajouterEmploye($prenom, $surnom, $Nom, $sexe, $email, $entreprise, $titre, $departement, $nomTable="employee_employee"){
        global $db;
        $pdo = $db -> pdo;
        
        $messageSuccess = "Réussite";                   // Reponse au traitement qui sera retourné à la fin   
        $messageErreur = "Une erreur est survenue :";
        
        if(empty($prenom) || empty($surnom) ||  empty($Nom) || empty($sexe) || empty($email) || empty($entreprise) || empty($titre) || empty($departement) ){
            return;
        }

        /* Note pour étudier: 
            Les valeurs des $colonnes doivent être identiques aux clés dans l'execution de la requete $stmt ->([  clé => valeur])
        */
        $colonnes = "EntrepriseID, FirstName, MiddleName, LastName, Gender, EmailAddress, Titre, Department, ModifiedDate";
        $valeurs = ":EntrepriseID, :FirstName, :MiddleName, :LastName, :Gender, :EmailAddress, :Titre, :Department, :ModifiedDate";

        
        $derniereMod = "";

        $requete = "INSERT INTO $nomTable ($colonnes) VALUES ($valeurs)";

        try{
            $stmt = $pdo->prepare($requete);
            $stmt -> execute([
                "EntrepriseID"=>$entreprise,
                "FirstName"=>$prenom,
                "MiddleName"=>$surnom,                
                "LastName"=>$Nom,
                "Gender"=>$sexe,
                "EmailAddress"=>$email,
                "Titre"=>$titre,
                "Department"=>$departement,
                "ModifiedDate"=>$derniereMod
            ]);
            return[
                "message" => $messageSuccess,
                "requete" => $requete,
                "success" => true
            ];          
        }catch(PDOException $erreur){
            echo "<h4>" . $messageErreur . $erreur->getMessage() . "</h4>";
           return[
                "message" => $messageErreur,
                "requete" => $requete,
                "success" => false
            ];
            
        }
    }

    /*--------------------------------------------------------------------------------------------------------------------------------
    |   function 
    |--------------------------------------------------------------------------------------------------------------------------------- */
    function modifierEmploye($prenom, $surnom, $Nom, $sexe, $email, $entreprise, $titre, $departement, $objetID, $nomTable="employee_employee"){
        global $db;
        $pdo = $db -> pdo;
        
        $messageSuccess = "Réussite";                   // Reponse au traitement qui sera retourné à la fin   
        $messageErreur = "Une erreur est survenue :";
        
        if(empty($prenom) || empty($surnom) ||  empty($Nom) || empty($sexe) || empty($email) || empty($entreprise) || empty($titre) || empty($departement) || empty($objetID) ){
            return;
        }

        $aujourdhui = date("Y-m-d H:i:s");
        $IDEmploye = intval($objetID);

        $requete = "UPDATE $nomTable 
        SET `EntrepriseID`=:EntrepriseID,`FirstName`=:FirstName,`MiddleName`=:MiddleName,`LastName`=:LastName,
            `Gender`=:Gender,`EmailAddress`=:EmailAddress,`Titre`=:Titre,`Department`=:Department,
            `ModifiedDate`=:ModifiedDate
        WHERE `EmployeeID`= :EmployeeID ";

        try{
            $stmt = $pdo->prepare($requete);
            $stmt -> execute([               
                "EntrepriseID"=>$entreprise,
                "FirstName"=>$prenom,
                "MiddleName"=>$surnom,                
                "LastName"=>$Nom,
                "Gender"=>$sexe,
                "EmailAddress"=>$email,
                "Titre"=>$titre,
                "Department"=>$departement,
                "ModifiedDate"=>$aujourdhui,
                "EmployeeID"=>$IDEmploye
            ]);
            return[
                "message" => $messageSuccess,
                "requete" => $requete,
                "success" => true
            ];          
        }catch(PDOException $erreur){
            echo "<h4>" . $messageErreur . $erreur->getMessage() . "</h4>";
           return[
                "message" => $messageErreur,
                "requete" => $requete,
                "success" => false
            ];
            
        }
    }    

    /*--------------------------------------------------------------------------------------------------------------------------------
    |   function 
    |--------------------------------------------------------------------------------------------------------------------------------- */
    function ajouterTypeTelephone($typeTelephone, $nomTable="employee_phonenumbertype"){
        global $db;
        $pdo = $db -> pdo;
        
        $messageSuccess = "Réussite";                   // Reponse au traitement qui sera retourné à la fin   
        $messageErreur = "Une erreur est survenue :";
        
        if(empty($typeTelephone)){
            return;
        }

        /* Note pour étudier: 
            Les valeurs des $colonnes doivent être identiques aux clés dans l'execution de la requete $stmt ->([  clé => valeur])
        */
        $colonnes = "PhoneNumberType,ModifiedDate";
        $valeurs = ":PhoneNumberType, :ModifiedDate";

        $derniereMod = "";

        $requete = "INSERT INTO $nomTable ($colonnes) VALUES ($valeurs)";

        try{
            $stmt = $pdo->prepare($requete);
            $stmt -> execute([
                "PhoneNumberType"=>$typeTelephone,
                "ModifiedDate"=>$derniereMod
            ]);
            return[
                "message" => $messageSuccess,
                "requete" => $requete,
                "success" => true
            ];          
        }catch(PDOException $erreur){
            echo "<h4>" . $messageErreur . $erreur->getMessage() . "</h4>";
           return[
                "message" => $messageErreur,
                "requete" => $requete,
                "success" => false
            ];
            
        }
    }

    /*--------------------------------------------------------------------------------------------------------------------------------
    |   function 
    |--------------------------------------------------------------------------------------------------------------------------------- */
    function modifiertypeTelephone($typeTelephone, $objetID, $nomTable="employee_phonenumbertype"){
        global $db;
        $pdo = $db -> pdo;
        
        $messageSuccess = "Réussite";                   // Reponse au traitement qui sera retourné à la fin   
        $messageErreur = "Une erreur est survenue :";
        
        if(empty($typeTelephone) || empty($objetID)){
            return;
        }

        $aujourdhui = date("Y-m-d H:i:s");
        $IDTypeTelephone = intval($objetID);

        $requete = "UPDATE $nomTable 
        SET `PhoneNumberType`=:PhoneNumberType,`ModifiedDate`=:ModifiedDate
        WHERE `PhoneNumberTypeID`= :PhoneNumberTypeID ";

        try{
            $stmt = $pdo->prepare($requete);
            $stmt -> execute([               
                "PhoneNumberType"=>$typeTelephone,
                "ModifiedDate"=>$aujourdhui,
                "PhoneNumberTypeID"=>$IDTypeTelephone
            ]);
            return[
                "message" => $messageSuccess,
                "requete" => $requete,
                "success" => true
            ];          
        }catch(PDOException $erreur){
            echo "<h4>" . $messageErreur . $erreur->getMessage() . "</h4>";
           return[
                "message" => $messageErreur,
                "requete" => $requete,
                "success" => false
            ];
            
        }
    }        

    /*--------------------------------------------------------------------------------------------------------------------------------
    |   function 
    |--------------------------------------------------------------------------------------------------------------------------------- */
    function ajouterTelephone($employeID, $typeTelephone, $numTelephone, $nomTable = "employee_phonenumber"){
        global $db;
        $pdo = $db -> pdo;
        
        $messageSuccess = "Réussite";                   // Reponse au traitement qui sera retourné à la fin   
        $messageErreur = "Une erreur est survenue :";
        
        if(empty($employeID) || empty($typeTelephone) || empty($numTelephone)){
            return;
        }

        /* Traitement pour afficher numéro de téléphone en format (###) ###-#### */
        $num1 = substr($numTelephone,0,3); 
        $num2 = substr($numTelephone,4,3);
        $num3 = substr($numTelephone,6,4);
        $numTelFormat = "(" . $num1 . ") " . $num2 . "-" .  $num3; 


        $colonnes = "EmployeeID,PhoneNumberTypeID, PhoneNumber, ModifiedDate";
        $valeurs = ":EmployeeID, :PhoneNumberTypeID, :PhoneNumber, :ModifiedDate";

        $derniereMod = "";

        $requete = "INSERT INTO $nomTable ($colonnes) VALUES ($valeurs)";

        try{
            $stmt = $pdo->prepare($requete);
            $stmt -> execute([
                "EmployeeID"=>$employeID,
                "PhoneNumberTypeID"=>$typeTelephone,
                "PhoneNumber"=>$numTelFormat,
                "ModifiedDate"=>$derniereMod
            ]);
            return[
                "message" => $messageSuccess,
                "requete" => $requete,
                "success" => true
            ];          
        }catch(PDOException $erreur){
            echo "<h4>" . $messageErreur . $erreur->getMessage() . "</h4>";
           return[
                "message" => $messageErreur,
                "requete" => $requete,
                "success" => false
            ];
            
        }
    }

    /*--------------------------------------------------------------------------------------------------------------------------------
    |   function 
    |--------------------------------------------------------------------------------------------------------------------------------- */
    function modifierTelephone($employeID, $typeTelephone, $numTelephone, $objetID, $nomTable = "employee_phonenumber"){
        global $db;
        $pdo = $db -> pdo;
        
        $messageSuccess = "Réussite";                   // Reponse au traitement qui sera retourné à la fin   
        $messageErreur = "Une erreur est survenue :";
        
        if(empty($employeID) || empty($typeTelephone) || empty($numTelephone) || empty($objetID)){
            return;
        }

        /* Traitement pour afficher numéro de téléphone en format (###) ###-#### */
        $num1 = substr($numTelephone,0,3); 
        $num2 = substr($numTelephone,4,3);
        $num3 = substr($numTelephone,6,4);
        $numTelFormat = "(" . $num1 . ") " . $num2 . "-" .  $num3; 

        $aujourdhui = date("Y-m-d H:i:s");
        $IDTelephone = intval($objetID);

        $requete = "UPDATE $nomTable 
        SET `EmployeeID`=:EmployeeID,`ModifiedDate`=:ModifiedDate,`PhoneNumberTypeID`=:PhoneNumberTypeID,`PhoneNumber`=:PhoneNumber
        WHERE `PhoneNumberID`= :PhoneNumberID ";

        try{
            $stmt = $pdo->prepare($requete);
            $stmt -> execute([               
                "EmployeeID"=>$employeID,
                "ModifiedDate"=>$aujourdhui,
                "PhoneNumberTypeID"=>$typeTelephone,
                "PhoneNumber"=>$numTelFormat,
                "PhoneNumberID"=>$IDTelephone
            ]);
            return[
                "message" => $messageSuccess,
                "requete" => $requete,
                "success" => true
            ];          
        }catch(PDOException $erreur){
            echo "<h4>" . $messageErreur . $erreur->getMessage() . "</h4>";
           return[
                "message" => $messageErreur,
                "requete" => $requete,
                "success" => false
            ];
            
        }
    }    

    /*--------------------------------------------------------------------------------------------------------------------------------
    |   function 
    |--------------------------------------------------------------------------------------------------------------------------------- */
    function supprimerObjet($nomTable, $nomChamp, $valeur){
        global $db;
        $pdo = $db->pdo;

        $messageSuccess = "Réussite";                   
        $messageErreur = "Une erreur est survenue :";

        if(empty($nomTable) || empty($nomChamp) || empty($valeur)){
            return;
        }


    
        $requete = "DELETE FROM $nomTable WHERE $nomChamp = ?";

        try{
            $stmt = $pdo->prepare($requete);
            $stmt->execute([$valeur]);    
            return[
                "message"=>$messageSuccess,
                "requete"=>$requete,
                "success"=>true
            ];
        }catch(PDOException $erreur){
            echo "<h4>" . $messageErreur . $erreur->getMessage() . "</h4>";
            return[
                "message"=>$messageErreur,
                "requete"=>$requete,
                "success"=>false
            ];
        }

    }    

?>
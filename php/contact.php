<?php 
    $array=array("firstname"=>"","name"=>"","email"=>"","phone"=>"","message"=>"","firstnameError"=>"","nameError"=>"","emailError"=>"","phoneError"=>"","messageError"=>"","isSuccess"=>false);
    $emailTo="contact@rivierenathan.fr";

    if($_SERVER["REQUEST_METHOD"]=="POST"){
        // On nettoie tous les champs reçus avant de les valider un par un
        $array["firstname"]=verifyInput($_POST["firstname"]);
        $array["name"]=verifyInput($_POST["name"]);
        $array["email"]=verifyInput($_POST["email"]);
        $array["phone"]=verifyInput($_POST["phone"]);
        $array["message"]=verifyInput($_POST["message"]);
        $array["isSuccess"]=true;
        $emailText="";

        // Chaque champ obligatoire manquant ou invalide passe isSuccess à false
        // et alimente son *Error correspondant, affiché sous le champ côté client

        if(empty($array["firstname"])){
            $array["firstnameError"] = "Veuillez renseigner votre prénom !";
            $array["isSuccess"]=false;
        }else{
            $emailText .="Prénom : {$array['firstname']}\n";
        }
        if(empty($array["name"])){
            $array["nameError"] = "Veuillez indiquer votre nom !";
            $array["isSuccess"]=false;
        }else{
            $emailText .="Nom : {$array['name']}\n";
        }
        if(!isEmail($array["email"])){
            $array["emailError"] = "Entrez un email valide !";
            $array["isSuccess"]=false;
        }else{
            $emailText .="email : {$array['email']}\n";
        }
        if(!empty($array["phone"])){
            $emailText .="Téléphone : {$array['phone']}\n";
        }
        if(empty($array["message"])){
            $array["messageError"] = "Qu'est-ce que tu veux me dire ?";
            $array["isSuccess"]=false;
        }else{
            $emailText .="Message : {$array['message']}\n";
        }
        if($array["isSuccess"]){
            $safeFirstname = stripHeaderInjection($array['firstname']);
            $safeName = stripHeaderInjection($array['name']);
            $safeEmail = stripHeaderInjection($array['email']);
            $headers="from: {$safeFirstname} {$safeName} <{$safeEmail}>\r\nReply-to: {$safeEmail}";
            mail($emailTo,"Un message de votre site",$emailText,$headers);
        }

        echo json_encode($array);
    };

    function isEmail($var){
        return filter_var($var, FILTER_VALIDATE_EMAIL);
    };

    // Empêche l'injection d'en-têtes mail (CRLF) via les champs utilisés dans $headers
    function stripHeaderInjection($var){
        return str_replace(array("\r", "\n"), '', $var);
    };

    function verifyInput($var){
        $var=trim($var);
        $var=stripslashes($var);
        $var=htmlspecialchars($var);
        return $var;
    };


?>
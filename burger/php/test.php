<?php 

    try{
        //type de base de donnée, hote, nom de la base -- nom utilisateur -- password -- exception
        $database = new PDO("mysql:host=localhost;dbname=store;charset=utf8","root",'');
        $database->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    }catch(Exception $e){
        die("ERROR : ".$e->getMessage()."<br>Impossible de se connecter à la base de donnée");
    }
    

    $sql = $database->prepare('INSERT INTO customers (first_name, last_name) VALUES(?,?)');

    $firstName = "Johny";
    $lastName = "Halliday";

    $sql->execute(array($firstName,$lastName));
?>
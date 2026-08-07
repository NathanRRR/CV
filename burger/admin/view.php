<?php
    //On récupère déja la base de donnée
    require 'database.php';

    // Si on a un id de donné
    if(!empty($_GET['id'])) {
        // On garde l'id que l'on check pour éviter les injections 
        $id = checkInput($_GET['id']);
    }

    //On se connecte à la base de donnée
    $db = Database::connect();
    // On prépare la requete
    $statement = $db->prepare("SELECT items.id, items.name, items.description, items.price, items.image, categories.name AS category FROM items LEFT JOIN categories ON items.category = categories.id WHERE items.id = ?");
    // On l'exécute avec l'id
    $statement->execute(array($id));
    // Une seule ligne à prendre dans le résultat de la requête
    $item = $statement->fetch();
    // On se déconnecte
    Database::disconnect();

    function checkInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
    }

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Burger Code View</title>
        <meta charset="utf-8"/>
        <!-- Pour avoir du responsive on prend la taille de l'écran-->
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <!-- On importe jquery et bootstrap -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-u1OknCvxWvY5kfmNBILK2hRnQC3Pr17a+RTT6rIHI7NnikvbZlHgTPOOmMi466C8" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">
        <link href='http://fonts.googleapis.com/css?family=Holtwood+One+SC' rel='stylesheet' type='text/css'>
        <link rel="stylesheet" href="../css/styles.css">
    </head>

    <body>
    <h1 class="text-logo"><span class="bi-shop"></span> Burger Code <span class="bi-shop"></span></h1>
      <div class="container admin">
        <div class="row">
            <div class="col-md-6">
                <h1><strong>Voir un item</strong></h1>
                <br>
                <form>
                    <div>
                        <label>Nom : </label><?php echo '  '.$item['name'];?>
                    </div>
                    <br>
                    <div>
                        <label>Description : </label><?php echo '  '.$item['description'];?>
                    </div>
                    <br>
                    <div>
                        <label>Prix : </label><?php echo '  '.number_format((float)$item['price'], 2, '.', ''). ' €';?>
                    </div>
                    <br>
                    <div>
                        <label>Catégorie : </label><?php echo '  '.$item['category'];?>
                    </div>
                    <br>
                    <div>
                        <label>Image : </label><?php echo '  '.$item['image'];?>
                    </div>
                </form>
                <br>
                <div class="form-actions">
                <a class="btn btn-primary" href="index.php"><span class="bi-arrow-left"></span> Retour</a>
                </div>
            </div>
          <div class="col-md-6 site"> <!-- site pour avoir la bonne police d'écriture -->
            <div class="img-thumbnail">
              <img src="<?php echo '../images/'.$item['image'];?>" alt="...">
              <div class="price"><?php echo number_format((float)$item['price'], 2, '.', ''). ' €';?></div>
              <div class="caption">
                <h4><?php echo $item['name'];?></h4>
                <p><?php echo $item['description'];?></p>
              </div>
            </div>
          </div>
        </div>
      </div>   
    </body>
    
</html>
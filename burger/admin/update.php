<?php
     
    require 'database.php';

    if(!empty($_GET['id'])){
        $id=checkInput($_GET['id']);
    }
 
    $nameError = $descriptionError = $priceError = $categoryError = $imageError = $name = $description = $price = $category = $image = "";

    // Si le post n'est pas vide : 2eme passage
    if(!empty($_POST)) {
        // On vérifie les champs
        $name               = checkInput($_POST['name']);
        $description        = checkInput($_POST['description']);
        $price              = checkInput($_POST['price']);
        $category           = checkInput($_POST['category']); 
        // $_FILES pour pouvoir récupérer l'image, le nom du fichier
        $image              = checkInput($_FILES["image"]["name"]);
        // Chemin de l'image
        $imagePath          = '../images/'. basename($image);
        $imageExtension     = pathinfo($imagePath,PATHINFO_EXTENSION);
        // succèes du formulaire
        $isSuccess          = true;
        
        if(empty($name)) {
            $nameError = 'Ce champ ne peut pas être vide';
            $isSuccess = false;
        }
        if(empty($description)) {
            $descriptionError = 'Ce champ ne peut pas être vide';
            $isSuccess = false;
        } 
        if(empty($price)) {
            $priceError = 'Ce champ ne peut pas être vide';
            $isSuccess = false;
        } 
        if(empty($category)) {
            $categoryError = 'Ce champ ne peut pas être vide';
            $isSuccess = false;
        }
        if(empty($image)) {
            $isImageUpdated=false;
        }
        else {
            $isImageUpdated=true;
            $isUploadSuccess = true;
            // On regarde si il y a des erreurs
            if($imageExtension != "jpg" && $imageExtension != "png" && $imageExtension != "jpeg" && $imageExtension != "gif" ) {
                $imageError = "Les fichiers autorises sont: .jpg, .jpeg, .png, .gif";
                $isUploadSuccess = false;
            }
            if(file_exists($imagePath)) {
                $imageError = "Le fichier existe deja";
                $isUploadSuccess = false;
            }
            if($_FILES["image"]["size"] > 500000) {
                $imageError = "Le fichier ne doit pas depasser les 500KB";
                $isUploadSuccess = false;
            }
            // si on n'a pas d'erreurs, on déplace l'image
            if($isUploadSuccess) {
                if(!move_uploaded_file($_FILES["image"]["tmp_name"], $imagePath)) {
                    $imageError = "Il y a eu une erreur lors de l'upload";
                    $isUploadSuccess = false;
                } 
            } 
        }
        
        //Si pas d'erreurs, on ajoute à la base de données
        if(($isSuccess && $isImageUpdated && $isUploadSuccess) || ($isSuccess && !$isImageUpdated)) {
            $db = Database::connect();
            if($isImageUpdated){
                $statement = $db->prepare("UPDATE items set name = ? , description = ? , price = ? , category = ? , image = ? WHERE id = ? ");
                $statement->execute(array($name,$description,$price,$category,$image,$id));
            }else{
                $statement = $db->prepare("UPDATE items set name = ? , description = ? , price = ? , category = ? WHERE id = ? ");
                $statement->execute(array($name,$description,$price,$category,$id));
             
            }
            Database::disconnect();
            //retour à la page d'index
            header("Location: index.php");
        }else if($isImageUpdated && !$isUploadSuccess){ //
            $db = Database::connect();
            $statement = $db->prepare("SELECT image FROM items WHERE id = ? ");
            $statement->execute(array($id));
            $item= $statement->fetch();
            $image = $item['image'];
            Database::disconnect();
        }
    }else {
        // La méthode post est vide, donc on prend les infos de la méthode get pour remplir
        $db = Database::connect();
        $statement = $db->prepare("SELECT * FROM items WHERE id = ? ");
        $statement->execute(array($id));
        $item= $statement->fetch();
        Database::disconnect();
        $name = $item['name'];
        $description = $item['description'];
        $price = $item['price'];
        $category = $item['category'];
        $image = $item['image'];

    }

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
        <title>Burger Code Update   </title>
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
                    <h1><strong>Modifier un item</strong></h1>
                    <br>
                    <!-- Méthode post pour l'id-->
                    <form class="form" action="<?php echo 'update.php?id='.$id;?>" role="form" method="post" enctype="multipart/form-data">
                        <br>
                        <div>
                            <label class="form-label" for="name">Nom:</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Nom" value="<?php echo $name;?>">
                            <span class="help-inline"><?php echo $nameError;?></span>
                        </div>
                        <br>
                        <div>
                            <label class="form-label" for="description">Description:</label>
                            <input type="text" class="form-control" id="description" name="description" placeholder="Description" value="<?php echo $description;?>">
                            <span class="help-inline"><?php echo $descriptionError;?></span>
                        </div>
                        <br>
                        <div>
                        <label class="form-label" for="price">Prix: (en €)</label>
                            <input type="number" step="0.01" class="form-control" id="price" name="price" placeholder="Prix" value="<?php echo $price;?>">
                            <span class="help-inline"><?php echo $priceError;?></span>
                        </div>
                        <br>
                        <div>
                            <label class="form-label" for="category">Catégorie:</label>
                            <select class="form-control" id="category" name="category">
                            <?php
                                $db = Database::connect();
                                $statement = $db->query('SELECT * FROM categories');
                                while($row = $statement->fetch()){
                                    if($row['id'] == $category) echo '<option selected="selected" value="'. $row['id'] .'">'. $row['name'] . '</option>';
                                else echo '<option value="'. $row['id'] .'">'. $row['name'] . '</option>';
                            }
                                Database::disconnect();
                               
                            ?>
                            </select>
                            <span class="help-inline"><?php echo $categoryError;?></span>
                        </div>
                        <br>
                        <div>
                            <label class="form-label" for="image">Image:</label>
                            <!-- Image actuelle -->
                            <p><?php echo $image;?></p>
                            <label for="image">Sélectionner une nouvelle image:</label>
                            <input type="file" id="image" name="image"> 
                            <span class="help-inline"><?php echo $imageError;?></span>
                        </div>
                        <br>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-success"><span class="bi-pencil"></span> Modifier</button>
                            <a class="btn btn-primary" href="index.php"><span class="bi-arrow-left"></span> Retour</a>
                       </div>
                    </form>
                </div>
                <div class="col-md-6 site">
                    <div class="img-thumbnail">
                        <img src="<?php echo '../images/'.$image;?>" alt="...">
                        <div class="price"><?php echo number_format((float)$price, 2, '.', ''). ' €';?></div>
                          <div class="caption">
                            <h4><?php echo $name;?></h4>
                            <p><?php echo $description;?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>   
    </body>
    
</html>
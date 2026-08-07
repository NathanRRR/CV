<!DOCTYPE html>
<html>
    <head>
        <title>Burger Code Admin</title>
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
                <h1><strong>Liste des items   </strong>
                    <a href="insert.php" class="btn btn-success btn-lg"><span class="bi-plus"></span> Ajouter</a>
                    <a href="restore.php" class="btn btn-outline-warning btn-lg"><span class="bi-arrow-counterclockwise"></span> Restaurer</a>
                </h1>
                <?php if(isset($_GET['restore'])): ?>
                    <p class="alert alert-success">Base de données restaurée depuis la dernière sauvegarde.</p>
                <?php endif; ?>
                <table class="table table-striped table-bordered">
                  <thead>
                    <tr>
                      <th>Nom</th>
                      <th>Description</th>
                      <th>Prix</th>
                      <th>Catégorie</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                        require 'database.php';
                        $db = Database::connect();
                        $statement = $db->query('SELECT items.id, items.name, items.description, items.price, categories.name AS category FROM items LEFT JOIN categories ON items.category = categories.id ORDER BY items.id DESC');
                        while($item = $statement->fetch()){
                            echo "<tr>";
                                echo "<td>".$item['name']."</td>";
                                echo "<td>".$item['description']."</td>";
                                echo "<td>".number_format((float)$item['price'], 2, '.', '')."€</td>";
                                echo "<td>".$item['category']."</td>";
                                echo "<td width=340>";
                                    echo '<a class="btn btn-secondary" href="view.php?id='.$item['id'].'"><span class="bi-eye"></span> Voir</a> ';
                                    echo '<a class="btn btn-primary" href="update.php?id='.$item['id'].'"><span class="bi-pencil"></span> Modifier</a> ';
                                    echo '<a class="btn btn-danger" href="delete.php?id='.$item['id'].'"><span class="bi-x"></span> Supprimer</a>';
                                echo "</td>";
                            echo "</tr>";
                        }
                        Database::disconnect();
                    ?>
                  </tbody>
                </table>
            </div>
        </div>
    </body>
    
</html>
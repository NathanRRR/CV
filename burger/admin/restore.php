<?php
    // Recharge database/backup.sql (généré par backup.php) pour tout remettre en état
    // après une suppression accidentelle ou volontaire depuis ce panel d'admin ouvert.
    require 'database.php';

    $backupFile = __DIR__ . '/../database/backup.sql';

    if (!file_exists($backupFile)) {
        die("Aucune sauvegarde trouvée. Utilisez d'abord le bouton Sauvegarder.");
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $db = Database::connect();
        $sql = file_get_contents($backupFile);
        // On retire les lignes de commentaire avant de découper : sinon le commentaire
        // d'en-tête (qui n'a pas de ";" à lui) se retrouve collé au premier vrai statement
        // par le split ci-dessous, et ce statement est perdu avec lui.
        $sql = preg_replace('/^--.*$/m', '', $sql);
        $statements = preg_split('/;\s*\n/', $sql);

        foreach ($statements as $statement) {
            $statement = trim($statement);
            if ($statement === '') {
                continue;
            }
            $db->exec($statement);
        }

        Database::disconnect();
        header('Location: index.php?restore=ok');
        exit;
    }
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Burger Code Restore</title>
        <meta charset="utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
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
                <h1><strong>Restaurer la base de données</strong></h1>
                <br>
                <form class="form" action="restore.php" role="form" method="post">
                    <br>
                    <p class="alert alert-warning">
                        Cette action va remplacer toutes les données actuelles par la dernière sauvegarde
                        (<?php echo date('d/m/Y H:i', filemtime($backupFile)); ?>). Continuer ?
                    </p>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-warning">Oui, restaurer</button>
                        <a class="btn btn-secondary" href="index.php">Non</a>
                    </div>
                </form>
            </div>
        </div>
    </body>

</html>

<?php
    // Sauvegarde categories + items dans database/backup.sql pour pouvoir tout restaurer
    // si quelqu'un vide la base depuis ce panel d'admin (volontairement ouvert, sans mot de passe).
    // Le backup doit rester un point de repère fixe et fiable : pas de déclenchement web,
    // seulement en ligne de commande (php backup.php) quand on veut volontairement le renouveler.
    if (php_sapi_name() !== 'cli') {
        http_response_code(403);
        die('Accès interdit.');
    }

    require 'database.php';

    $db = Database::connect();

    $sql  = "-- Sauvegarde générée le " . date('Y-m-d H:i:s') . "\n\n";
    $sql .= "TRUNCATE TABLE items;\n";
    $sql .= "TRUNCATE TABLE categories;\n\n";

    $categories = $db->query('SELECT * FROM categories')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($categories as $row) {
        $values = array_map(function($v) use ($db) { return $db->quote($v); }, $row);
        $sql .= "INSERT INTO categories (" . implode(', ', array_keys($row)) . ") VALUES (" . implode(', ', $values) . ");\n";
    }

    $sql .= "\n";

    $items = $db->query('SELECT * FROM items')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($items as $row) {
        $values = array_map(function($v) use ($db) { return $db->quote($v); }, $row);
        $sql .= "INSERT INTO items (" . implode(', ', array_keys($row)) . ") VALUES (" . implode(', ', $values) . ");\n";
    }

    Database::disconnect();

    file_put_contents(__DIR__ . '/../database/backup.sql', $sql);

    echo "Backup écrit dans database/backup.sql\n";
?>

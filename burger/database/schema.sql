-- Base de données "Burger Code" — création des tables + données de départ.
-- Ne crée PAS la base elle-même (le nom diffère entre local et Hostinger,
-- et l'utilisateur Hostinger n'a pas le droit CREATE DATABASE) : la base
-- doit déjà exister et être sélectionnée avant d'exécuter ce script.
--
-- En local (XAMPP) :
--   mysql -u root -e "CREATE DATABASE IF NOT EXISTS burger_code CHARACTER SET utf8mb4"
--   mysql -u root --default-character-set=utf8mb4 burger_code < schema.sql
--
-- Sur Hostinger : la base (u808438434_burger_code) existe déjà via hPanel —
-- ouvrir phpMyAdmin, la sélectionner dans la liste de gauche, onglet "Importer", choisir ce fichier.

DROP TABLE IF EXISTS items;
DROP TABLE IF EXISTS categories;

CREATE TABLE categories (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL
);

-- Pas de contrainte FOREIGN KEY sur "category" : restore.php fait
-- TRUNCATE TABLE items puis TRUNCATE TABLE categories, ce que MySQL/MariaDB
-- refuse dès qu'une FK référence la table truncatée (même vide).
CREATE TABLE items (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    description VARCHAR(255) NOT NULL,
    price       DECIMAL(5,2) NOT NULL,
    category    INT NOT NULL,
    image       VARCHAR(100) NOT NULL
);

-- Catégories, dans l'ordre des onglets (id=1 actif par défaut dans index.php)
INSERT INTO categories (id, name) VALUES
    (1, 'Burgers'),
    (2, 'Menus'),
    (3, 'Accompagnements'),
    (4, 'Salades'),
    (5, 'Desserts'),
    (6, 'Boissons');

-- Burgers (images b1.png à b6.png)
INSERT INTO items (name, description, price, category, image) VALUES
    ('Le Classique', 'Steak haché, salade, tomate, oignon, cornichon, ketchup', 6.90, 1, 'b1.png'),
    ('Le Bacon Cheddar', 'Steak haché, cheddar, bacon, oignons frits, salade, tomate', 7.90, 1, 'b2.png'),
    ('Le Double Cheese', 'Double steak haché, double cheddar, cornichon, oignon, sauce moutarde', 8.50, 1, 'b3.png'),
    ('Le Croustillant Poulet', 'Filet de poulet pané croustillant, salade, tomate, sauce', 6.90, 1, 'b4.png'),
    ('Le Filet de Poisson', 'Filet de poisson pané, sauce tartare, salade', 6.50, 1, 'b5.png'),
    ('Le Deluxe Bacon', 'Double steak haché, double cheddar, bacon, oignons frits, salade, tomate', 9.50, 1, 'b6.png');

-- Menus (burger + frites + boisson) (images m1.png à m6.png)
INSERT INTO items (name, description, price, category, image) VALUES
    ('Menu Classique', 'Le Classique, frites et boisson au choix', 9.90, 2, 'm1.png'),
    ('Menu Bacon Cheddar', 'Le Bacon Cheddar, frites et boisson au choix', 10.90, 2, 'm2.png'),
    ('Menu Double Cheese', 'Le Double Cheese, frites et boisson au choix', 11.50, 2, 'm3.png'),
    ('Menu Croustillant Poulet', 'Le Croustillant Poulet, frites et boisson au choix', 9.90, 2, 'm4.png'),
    ('Menu Filet de Poisson', 'Le Filet de Poisson, frites et boisson au choix', 9.50, 2, 'm5.png'),
    ('Menu Deluxe Bacon', 'Le Deluxe Bacon, frites et boisson au choix', 12.50, 2, 'm6.png');

-- Accompagnements (images s1.png à s5.png)
INSERT INTO items (name, description, price, category, image) VALUES
    ('Frites', 'Frites croustillantes, portion classique', 3.20, 3, 's1.png'),
    ('Onion Rings', 'Rondelles d''oignon panées et frites', 3.90, 3, 's2.png'),
    ('Nuggets de Poulet', 'Nuggets de poulet panés, par 6', 4.50, 3, 's3.png'),
    ('Jalapeños Poppers', 'Jalapeños fourrés au fromage, panés et frits', 4.50, 3, 's4.png'),
    ('Ailes de Poulet Épicées', 'Ailes de poulet marinées et épicées', 5.50, 3, 's5.png');

-- Salades (images sa1.png à sa5.png)
INSERT INTO items (name, description, price, category, image) VALUES
    ('Salade César Poulet Croustillant', 'Salade, poulet pané croustillant, parmesan, croûtons, sauce césar', 7.50, 4, 'sa1.png'),
    ('Salade César Poulet Grillé', 'Salade, poulet grillé, parmesan, croûtons, sauce césar', 7.50, 4, 'sa2.png'),
    ('Salade Champêtre', 'Mélange de salades, tomates cerises, concombre, maïs', 5.90, 4, 'sa3.png'),
    ('Salade Fraîcheur Poulet Croustillant', 'Mélange de salades, poulet pané croustillant, tomates cerises, concombre, maïs', 7.90, 4, 'sa4.png'),
    ('Salade Fraîcheur Poulet Grillé', 'Mélange de salades, poulet grillé, tomates cerises, concombre, maïs', 7.90, 4, 'sa5.png');

-- Desserts (images d1.png à d5.png)
INSERT INTO items (name, description, price, category, image) VALUES
    ('Moelleux au Chocolat', 'Cœur coulant chocolat et vanille, chantilly', 3.90, 5, 'd1.png'),
    ('Muffin', 'Muffin chocolat ou streusel', 2.90, 5, 'd2.png'),
    ('Donuts', 'Donuts glaçage chocolat', 2.50, 5, 'd3.png'),
    ('Milkshake', 'Milkshake vanille, chocolat ou fraise', 3.90, 5, 'd4.png'),
    ('Sundae', 'Glace vanille nappée chocolat, fraise ou caramel', 2.90, 5, 'd5.png');

-- Boissons (images bo1.png à bo6.png)
INSERT INTO items (name, description, price, category, image) VALUES
    ('Coca-Cola', 'Coca-Cola, 50cl', 2.50, 6, 'bo1.png'),
    ('Coca-Cola Light', 'Coca-Cola Light, 50cl', 2.50, 6, 'bo2.png'),
    ('Coca-Cola Zero', 'Coca-Cola Zero, 50cl', 2.50, 6, 'bo3.png'),
    ('Fanta Orange', 'Fanta Orange, 50cl', 2.50, 6, 'bo4.png'),
    ('Sprite', 'Sprite, 50cl', 2.50, 6, 'bo5.png'),
    ('Nestea Pêche Blanche', 'Nestea pêche blanche, 50cl', 2.50, 6, 'bo6.png');

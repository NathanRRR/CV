-- Sauvegarde générée le 2026-08-07 09:21:20

TRUNCATE TABLE items;
TRUNCATE TABLE categories;

INSERT INTO categories (id, name) VALUES ('1', 'Burgers');
INSERT INTO categories (id, name) VALUES ('2', 'Menus');
INSERT INTO categories (id, name) VALUES ('3', 'Accompagnements');
INSERT INTO categories (id, name) VALUES ('4', 'Salades');
INSERT INTO categories (id, name) VALUES ('5', 'Desserts');
INSERT INTO categories (id, name) VALUES ('6', 'Boissons');

INSERT INTO items (id, name, description, price, category, image) VALUES ('1', 'Le Classique', 'Steak haché, salade, tomate, oignon, cornichon, ketchup', '6.90', '1', 'b1.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('2', 'Le Bacon Cheddar', 'Steak haché, cheddar, bacon, oignons frits, salade, tomate', '7.90', '1', 'b2.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('3', 'Le Double Cheese', 'Double steak haché, double cheddar, cornichon, oignon, sauce moutarde', '8.50', '1', 'b3.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('4', 'Le Croustillant Poulet', 'Filet de poulet pané croustillant, salade, tomate, sauce', '6.90', '1', 'b4.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('5', 'Le Filet de Poisson', 'Filet de poisson pané, sauce tartare, salade', '6.50', '1', 'b5.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('6', 'Le Deluxe Bacon', 'Double steak haché, double cheddar, bacon, oignons frits, salade, tomate', '9.50', '1', 'b6.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('7', 'Menu Classique', 'Le Classique, frites et boisson au choix', '9.90', '2', 'm1.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('8', 'Menu Bacon Cheddar', 'Le Bacon Cheddar, frites et boisson au choix', '10.90', '2', 'm2.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('9', 'Menu Double Cheese', 'Le Double Cheese, frites et boisson au choix', '11.50', '2', 'm3.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('10', 'Menu Croustillant Poulet', 'Le Croustillant Poulet, frites et boisson au choix', '9.90', '2', 'm4.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('11', 'Menu Filet de Poisson', 'Le Filet de Poisson, frites et boisson au choix', '9.50', '2', 'm5.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('12', 'Menu Deluxe Bacon', 'Le Deluxe Bacon, frites et boisson au choix', '12.50', '2', 'm6.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('13', 'Frites', 'Frites croustillantes, portion classique', '3.20', '3', 's1.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('14', 'Onion Rings', 'Rondelles d\'oignon panées et frites', '3.90', '3', 's2.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('15', 'Nuggets de Poulet', 'Nuggets de poulet panés, par 6', '4.50', '3', 's3.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('16', 'Jalapeños Poppers', 'Jalapeños fourrés au fromage, panés et frits', '4.50', '3', 's4.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('17', 'Ailes de Poulet Épicées', 'Ailes de poulet marinées et épicées', '5.50', '3', 's5.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('18', 'Salade César Poulet Croustillant', 'Salade, poulet pané croustillant, parmesan, croûtons, sauce césar', '7.50', '4', 'sa1.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('19', 'Salade César Poulet Grillé', 'Salade, poulet grillé, parmesan, croûtons, sauce césar', '7.50', '4', 'sa2.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('20', 'Salade Champêtre', 'Mélange de salades, tomates cerises, concombre, maïs', '5.90', '4', 'sa3.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('21', 'Salade Fraîcheur Poulet Croustillant', 'Mélange de salades, poulet pané croustillant, tomates cerises, concombre, maïs', '7.90', '4', 'sa4.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('22', 'Salade Fraîcheur Poulet Grillé', 'Mélange de salades, poulet grillé, tomates cerises, concombre, maïs', '7.90', '4', 'sa5.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('23', 'Moelleux au Chocolat', 'Cœur coulant chocolat et vanille, chantilly', '3.90', '5', 'd1.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('24', 'Muffin', 'Muffin chocolat ou streusel', '2.90', '5', 'd2.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('25', 'Donuts', 'Donuts glaçage chocolat', '2.50', '5', 'd3.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('26', 'Milkshake', 'Milkshake vanille, chocolat ou fraise', '3.90', '5', 'd4.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('27', 'Sundae', 'Glace vanille nappée chocolat, fraise ou caramel', '2.90', '5', 'd5.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('28', 'Coca-Cola', 'Coca-Cola, 50cl', '2.50', '6', 'bo1.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('29', 'Coca-Cola Light', 'Coca-Cola Light, 50cl', '2.50', '6', 'bo2.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('30', 'Coca-Cola Zero', 'Coca-Cola Zero, 50cl', '2.50', '6', 'bo3.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('31', 'Fanta Orange', 'Fanta Orange, 50cl', '2.50', '6', 'bo4.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('32', 'Sprite', 'Sprite, 50cl', '2.50', '6', 'bo5.png');
INSERT INTO items (id, name, description, price, category, image) VALUES ('33', 'Nestea Pêche Blanche', 'Nestea pêche blanche, 50cl', '2.50', '6', 'bo6.png');

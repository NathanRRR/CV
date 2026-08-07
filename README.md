# CV Nathan Riviere

Site personnel de Nathan Riviere ([rivierenathan.fr](https://rivierenathan.fr)) : `index.html` à la racine est le CV/portfolio, et chaque sous-dossier est un mini-projet indépendant réalisé en cours de formation.

## Structure

- **racine** (`index.html`, `css/`, `js/`, `images/`) — page CV/portfolio.
- **`burger/`** — site vitrine d'un restaurant (menu en base de données) avec un panel d'admin CRUD (`burger/admin/`).
- **`actrices/`** — page statique de démo (slider avant/après).
- **`android/`** — vitrine de projets Android/Kotlin, avec `.apk` téléchargeables.
- **`voyage/`** — premier projet d'apprentissage HTML/CSS (template agence de voyage).
- **`serpent/`** — jeu du serpent en canvas/JS.
- **`php/contact.php`** — traitement du formulaire de contact de la page racine.

Aucun sous-dossier ne dépend d'un autre : CSS/JS sont dupliqués par projet, pas de build, pas de package manager.

## Stack

HTML/CSS/JS + jQuery et Bootstrap 5 (CDN) partout, PHP procédural côté serveur (pas de framework, pas d'autoloading). `burger/` utilise PDO/MySQL.

## Lancer en local

Servir le dossier avec Apache + PHP (XAMPP) et ouvrir `http://localhost/...`. Le `.htaccess` racine redirige toute URL inconnue vers `index.html`.

Pour `burger/`, une base MySQL est nécessaire :

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS burger_code CHARACTER SET utf8mb4"
mysql -u root --default-character-set=utf8mb4 burger_code < burger/database/schema.sql
```

Les identifiants de connexion sont dans `burger/admin/secret/info.local.ini` (local) / `info.prod.ini` (prod) — non versionnés.

Aucune commande de lint/test n'est configurée ; les changements se vérifient dans le navigateur.

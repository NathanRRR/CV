<?php 

    class Database {
        private static $connection = null;

        public static function connect(){
            try{
                //identifiants lus depuis secret/info.local.ini (XAMPP) ou secret/info.prod.ini (Hostinger)
                //selon l'environnement (hors dépôt git, protégé par .htaccess)
                //$env = 'local';
                $env = in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1']) ? 'local' : 'prod';
                $config = parse_ini_file(__DIR__ . "/secret/info.$env.ini");
                self::$connection = new PDO("mysql:host=".$config['host'].";dbname=".$config['dbname'].";charset=utf8",$config['user'],$config['password']);
                self::$connection->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
            }catch(Exception $e){
                die("ERROR : ".$e->getMessage()."<br>Impossible de se connecter à la base de donnée");
            }
            return self::$connection;
        }

        public static function disconnect(){
            self::$connection = null;
        }

    }
    Database::connect();

?>
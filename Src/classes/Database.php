<?php
    // Functie: classdefinitie Database (maakt de PDO-verbinding)
    // Auteur: Mohamed El Majaiti 

    require_once __DIR__ . '/../config.php';

    class Database {

        // Eigenschappen
        private string $host;
        private string $dbName;
        private string $dbUsername;
        private string $dbPassword;
        private ?PDO $connection = null;

        // Haalt de instellingen op uit config.php
        public function __construct() {
            $config = getConfig();
            $this->host = $config['host'];
            $this->dbName = $config['db'];
            $this->dbUsername = $config['user'];
            $this->dbPassword = $config['pass'];
        }

        // Maakt de verbinding met de database en geeft die terug
        public function connect(): PDO {
            if ($this->connection === null) {
                try {
                    $this->connection = new PDO(
                        "mysql:host=$this->host;dbname=$this->dbName;charset=utf8mb4",
                        $this->dbUsername,
                        $this->dbPassword
                    );
                    // Fouten als exception laten komen
                    $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                } catch (PDOException $e) {
                    die("Verbinding met de database mislukt: " . $e->getMessage());
                }
            }
            return $this->connection;
        }
    }
?>
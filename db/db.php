<?php

class Database {

    private $host;
    private $username;
    private $password;
    private $database;
    private $port;
    private $connection;

    private $config;

    private $instance = null;

    public function __construct() {
        // Usar include para capturar siempre el valor devuelto
        $configPath = $_SERVER['DOCUMENT_ROOT'] . '/japenb/pruebas/api/db/config.php';
        $this->config = include $configPath;

        // Verificar si se cargó correctamente
        if (!is_array($this->config)) {
            die("Error: No se pudo cargar la configuración desde config.php");
        }

        $this->host = $this->config['mysql']['host'];
        $this->username = $this->config['mysql']['username']; 
        $this->password = $this->config['mysql']['password'];
        $this->database = $this->config['mysql']['database'];
        $this->port = $this->config['mysql']['port'];    

        $this->connection = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->database,
            $this->port
        );

        if ($this->connection->connect_error) {
            die("Connection failed: " . $this->connection->connect_error);
        }
        $this->connection->set_charset('utf8mb4');
    }

    public function getConnection() {
        return $this->connection;
    }

    public static function getInstance(){
        if(self::$instance == null){
            self::$instance = new self();
        }
        return self::$instance;
    }

}


// $database = new Database();
// echo $database->getConnection()->host_info;
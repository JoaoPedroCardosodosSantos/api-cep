<?php

class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    private $charset;
    public $conn;

    public function __construct() {
        // Carrega variáveis do .env
        $env = parse_ini_file(__DIR__ . '/../.env');

        $this->host     = $env['DB_HOST'] ?? 'localhost';
        $this->db_name  = $env['DB_NAME'] ?? '';
        $this->username = $env['DB_USER'] ?? '';
        $this->password = $env['DB_PASS'] ?? '';
        $this->charset  = $env['DB_CHARSET'] ?? 'utf8mb4';
    }

    public function getConnection() {
        $this->conn = null;

        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset={$this->charset}";

            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch (PDOException $e) {
            die(json_encode([
                "erro" => "Erro na conexão com o banco de dados"
            ]));
        }

        return $this->conn;
    }
}

?>
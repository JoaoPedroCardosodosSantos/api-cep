<?php
class Cep {
    private $conn;
    private $table = "cep";

    public $codigo;
    public $logradouro;
    public $bairro;
    public $cidade;
    public $estado;
    public $cep;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function listar() {
        $query = "SELECT * FROM {$this->table}";
        return $this->conn->query($query);
    }

    public function buscar($codigo) {
        $query = "SELECT * FROM {$this->table} WHERE codigo = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$codigo]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function criar() {
        $query = "INSERT INTO {$this->table} 
                  (logradouro, bairro, cidade, estado, cep) 
                  VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            $this->logradouro, $this->bairro, 
            $this->cidade, $this->estado, $this->cep
        ]);
    }

    public function atualizar($codigo) {
        $query = "UPDATE {$this->table} 
                  SET logradouro=?, bairro=?, cidade=?, estado=?, cep=? 
                  WHERE codigo=?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            $this->logradouro, $this->bairro, 
            $this->cidade, $this->estado, $this->cep, $codigo
        ]);
    }

    public function deletar($codigo) {
        $query = "DELETE FROM {$this->table} WHERE codigo=?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$codigo]);
    }
}

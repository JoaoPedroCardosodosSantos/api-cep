<?php
require_once __DIR__ . '/../models/Cep.php';
require_once __DIR__ . '/../views/Response.php';

class CepController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function processRequest($method, $params) {
        $cep = new Cep($this->db);

        switch ($method) {
            case 'GET':
                if (isset($params['codigo'])) {
                    $data = $cep->buscar($params['codigo']);
                    Response::json($data ?: ["mensagem" => "Registro não encontrado"]);
                } else {
                    $stmt = $cep->listar();
                    Response::json($stmt->fetchAll(PDO::FETCH_ASSOC));
                }
                break;

            case 'POST':
                $input = json_decode(file_get_contents("php://input"), true);
                if (!$input) {
                    Response::json(["erro" => "Dados inválidos"], 400);
                    return;
                }
                $cep->logradouro = $input['logradouro'];
                $cep->bairro = $input['bairro'];
                $cep->cidade = $input['cidade'];
                $cep->estado = $input['estado'];
                $cep->cep = $input['cep'];
                $ok = $cep->criar();
                Response::json(["mensagem" => $ok ? "Registro inserido" : "Erro ao inserir"]);
                break;

            case 'PUT':
                if (!isset($params['codigo'])) {
                    Response::json(["erro" => "Informe o código"], 400);
                    return;
                }
                $input = json_decode(file_get_contents("php://input"), true);
                $cep->logradouro = $input['logradouro'];
                $cep->bairro = $input['bairro'];
                $cep->cidade = $input['cidade'];
                $cep->estado = $input['estado'];
                $cep->cep = $input['cep'];
                $ok = $cep->atualizar($params['codigo']);
                Response::json(["mensagem" => $ok ? "Registro atualizado" : "Erro ao atualizar"]);
                break;

            case 'DELETE':
                if (!isset($params['codigo'])) {
                    Response::json(["erro" => "Informe o código"], 400);
                    return;
                }
                $ok = $cep->deletar($params['codigo']);
                Response::json(["mensagem" => $ok ? "Registro excluído" : "Erro ao excluir"]);
                break;

            default:
                Response::json(["erro" => "Método não permitido"], 405);
        }
    }
}

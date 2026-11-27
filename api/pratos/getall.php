<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

use PDO;
use PDOException;
use Throwable;

use RestauranteLegal\Config\Database;
use RestauranteLegal\DAO\PratoDAO;

// Headers obrigatórios
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . '/../../Config/Database.php';
require_once __DIR__ . '/../../DAO/PratoDAO.php';

try {
    $database = new Database();
    $db = $database->conectar();

    $pratoDAO = new PratoDAO($db);

    $stmt = $pratoDAO->getall();
    $pratos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($pratos) > 0) {
        http_response_code(200);
        echo json_encode($pratos);
    } else {
        http_response_code(404);
        echo json_encode(["Mensagem" => "Nenhum prato encontrado."]);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["Erro de Banco de Dados" => $e->getMessage()]);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(["Erro" => $e->getMessage()]);
}
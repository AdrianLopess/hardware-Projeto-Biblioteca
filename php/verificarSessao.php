<?php
require_once "config.php";

header("Content-Type: application/json");
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario_id'])) {
    http_response_code(401);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Sessao nao autenticada"
    ]);
    exit;
}
http_response_code(200);
echo json_encode([
    "sucesso" => true,
    "usuario" => $_SESSION['usuario_nome'],
    "adm" => $_SESSION["usuario_adm"]
]);
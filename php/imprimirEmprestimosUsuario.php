<?php
require_once "config.php";
header("Content-Type: application/json");
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if(isset($_SESSION['usuario_id'])){
    $id = $_SESSION['usuario_id'];
}else{
    http_response_code(401);
    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Sessao indefinida"
    ]);
    exit;
}
$usuarios = json_decode(file_get_contents(USUARIOS_JSON), true);
if (
    !is_array($usuarios) ||
    !isset($usuarios['usuarios']) ||
    !is_array($usuarios['usuarios'])
) {
    http_response_code(500);
    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Formato de arquivo invalido"
    ]);
    exit;
}
$usuarios = $usuarios["usuarios"];
$emprestimos = [];
$encontrado = false;
foreach ($usuarios as $indice => $usuario) {
    if ($usuario['id'] == $id) {
        $emprestimos = $usuarios[$indice]['emprestimos'];
        $encontrado = true;
        break; 
    }
}
if($encontrado == false){
    http_response_code(404);
    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Usuario nao encontrado"
    ]);
    exit;
}else{
    http_response_code(200);
        echo json_encode([
            "sucesso" => true,
            "mensagem" => "Sucesso na consulta",
            "emprestimos" => $emprestimos
        ]);
}

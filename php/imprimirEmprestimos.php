<?php
require_once "config.php";
header("Content-Type: application/json");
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
$emprestimosUsuario = [];
$encontrado = false;
foreach ($usuarios as $indice => $usuario) {
    $emprestimosUsuario = $usuarios[$indice]['emprestimos'];
    $emprestimos[]= [
        "id" => $usuarios[$indice]["id"],
        "nome"=> $emprestimosUsuario["nome"],
        "emprestimos" => $emprestimosUsuario
    ];
}
http_response_code(200);
echo json_encode([
    "sucesso" => true,
    "mensagem" => "Sucesso na consulta",
    "emprestimos" => $emprestimos
]);


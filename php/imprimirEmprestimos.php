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
foreach ($usuarios as $usuario) {
    if(!isset($usuario['emprestimos']) || !is_array($usuario['emprestimos'])){
        http_response_code(500);
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Formato de arquivo invalido"
        ]);
        exit;
    }
    $emprestimosUsuario = $usuario['emprestimos'];
    foreach($emprestimosUsuario as $item){
        $emprestimos[]= [
            "id" => $usuario["id"],
            "nome"=> $usuario["nome"],
            "idLivro" => $item['id'],
            "titulo" => $item['nome'],
            "data_retirada" => $item['data_retirada'],
            "data_devolucao_prevista" => $item['data_devolucao_prevista'],
            "data_devolucao_efetiva" => $item['data_devolucao_efetiva'],
            "atrasado" => $item['atrasado']
        ];
    }
}
http_response_code(200);
echo json_encode([
    "sucesso" => true,
    "mensagem" => "Sucesso na consulta",
    "emprestimos" => $emprestimos
]);


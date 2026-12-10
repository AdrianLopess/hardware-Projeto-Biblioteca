<?php
require_once "config.php";
header("Content-Type: application/json");
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

$id = $_SESSION['usuario_id'];
$idLivro = $_POST['id'];


$livros = json_decode(file_get_contents(TITULOS_JSON), true);
$usuarios = json_decode(file_get_contents(USUARIOS_JSON), true);


$arquivo = USUARIOS_JSON;
$fp = fopen($arquivo, "c+");
if (!$fp || !flock($fp, LOCK_EX)) {
    if ($fp) {
        fclose($fp);
    }

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro ao acessar o arquivo de usuários"
    ]);

    exit;
}
$conteudo = stream_get_contents($fp);
$dados = ($conteudo === '')
    ? ["usuarios" => []]
    : json_decode($conteudo, true);

if (!is_array($dados) || !isset($dados['usuarios']) || !is_array($dados['usuarios'])) {
    flock($fp, LOCK_UN);
    fclose($fp);

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Formato de arquivo inválido"
    ]);

    exit;
}

$usuarios = $dados['usuarios'];
if (!is_array($usuarios)) {
    flock($fp, LOCK_UN);
    fclose($fp);

    http_response_code(500);
    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Formato de arquivo invalido"
    ]);
    exit;
}


$arquivoLivro = TITULOS_JSON;
$fp1 = fopen($arquivoLivro, "c+");
if (!$fp1 || !flock($fp1, LOCK_EX)) {
    if ($fp1) {
        fclose($fp1);
    }

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro ao acessar o arquivo de usuários"
    ]);

    exit;
}
$conteudoLivro = stream_get_contents($fp1);
$dadosLivro = ($conteudoLivro === '')
    ? ["usuarios" => []]
    : json_decode($conteudoLivro, true);

if (!is_array($dadosLivro) || !isset($dadosLivro['usuarios']) || !is_array($dadosLivro['usuarios'])) {
    flock($fp1, LOCK_UN);
    fclose($fp1);

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Formato de arquivo inválido"
    ]);

    exit;
}

$livros = $dadosLivro['usuarios'];
if (!is_array($livros)) {
    flock($fp1, LOCK_UN);
    fclose($fp1);

    http_response_code(500);
    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Formato de arquivo invalido"
    ]);
    exit;
}
$userEncontrado = false;
$livroEncontrado = false;
$indexUser;
$nomeLivro;
foreach($usuarios as $indice => $usuario){
    if ($usuario["id"] == $id) {
        $userEncontrado = true;
        $indexUser = $indice;
    }
}
foreach($livros as $livro){
    if($idLivro == $livro["id"]){
        $livroEncontrado = true;
        $nomeLivro = $livro["nome"];
    }
}
if(!$userEncontrado || !$livroEncontrado){
    http_response_code(404);
    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Dados nao encontrados"
    ]);
    exit;
}
$data = new DateTimeImmutable();
$data = $data->modify("+7 days");
$usuarios[$indexUser]['emprestimos'][] = [
    "id" => $idLivro,
    "nome"=> $nomeLivro,
    "data_retirada" => date("Y-m-d"),
    "data_devolucao_prevista" => $data,
    "data_devolucao_efetiva" => null,
    "atrasado" => false
];

$dados = [
    "usuarios" => $usuarios
];
$json = json_encode(
    $dados,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
);
rewind($fp);
ftruncate($fp, 0);
fwrite($fp, $json);

flock($fp, LOCK_UN);
fclose($fp);
flock($fp1, LOCK_UN);
fclose($fp1);

http_response_code(201);
echo json_encode([
    "sucesso" => true,
    "mensagem" => "Emprestimo realizado com sucesso!"
]);

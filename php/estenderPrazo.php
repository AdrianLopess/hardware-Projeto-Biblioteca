<?php
header("Content-Type: application/json");
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

if(!isset($_SESSION['usuario_id']) || !isset($_POST['id'])){
    http_response_code(404);
    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Dados necessarios nao foram encontrados"
    ]);
    exit;
}
$id = $_SESSION['usuario_id'];
$idLivro = $_POST['id'];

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
$livros = TITULOS_JSON;
$fp1 = fopen($livros, "c+");
if (!$fp1 || !flock($fp1, LOCK_EX)) {
    if ($fp1) {
        fclose($fp1);
    }

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro ao acessar arquivo de titulos"
    ]);

    exit;
}
$conteudoLivro = stream_get_contents($fp1);
$dadosLivro = ($conteudoLivro === '')
    ? ["biblioteca" => []]
    : json_decode($conteudoLivro, true);
if(!is_array($dadosLivro || !isset($dadosLivro['biblioteca']) || !is_array($dadosLivro['biblioteca']) )){
    flock($fp, LOCK_UN);
    fclose($fp);

    flock($fp1, LOCK_UN);
    fclose($fp1);

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Formato de arquivo inválido"
    ]);

    exit;
}
$dadosLivro = $dadosLivro['biblioteca'];
$intervaloDevolucao = intval($dadosLivro['intervalo_devolucao']);

$userEncontrado = false;
$livroEncontrado = false;
$indexUser;
$nomeLivro;
foreach($usuarios as $usuario){
    if ($usuario["id"] == $id) {
        $userEncontrado = true;
        foreach($usuario['emprestimos'] as $emprestimo){
            if($emprestimo['id'] == $idLivro){
                $livroEncontrado = true;
                $data = new DateTimeImmutable($emprestimo['data_devolucao_prevista']);
                $data = $data->modify("+$intervaloDevolucao days")->format("Y-m-d");
                $emprestimo['data_devolucao_prevista'] = $data;
            }
        }
    }
}
if(!$userEncontrado || !$livroEncontrado){
    http_response_code(404);
    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Dados nao encontrados"
    ]);
    flock($fp, LOCK_UN);
    fclose($fp);

    flock($fp1, LOCK_UN);
    fclose($fp1);
    exit;
}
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

http_response_code(200);
echo json_encode([
    "sucesso" => true,
    "mensagem" => "Prazo estendido com sucesso!"
]);
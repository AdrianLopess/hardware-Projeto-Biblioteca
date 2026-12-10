<?php
require_once "config.php";
header("Content-Type: application/json");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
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
$userEncontrado = false;
$emprestimoEncontrado = false;
foreach ($usuarios as $usuario) {
    if ($usuario['id'] == $id) {
        $userEncontrado = true;
        foreach ($usuario['emprestimos'] as $emprestimo) {
            if ($emprestimo['id'] == $idLivro) {
                $emprestimoEncontrado = true;

                $emprestimo["data_devolucao_efetiva"] = (new DateTimeImmutable())->format("Y-m-d");
                if ($emprestimo['data_devolucao_efetiva'] > $emprestimo['data_devolucao_prevista']) {
                    $emprestimo['atrasado'] = true;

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
                    exit;
                }
            }
        }
    }
}
if ($userEncontrado == false || $emprestimoEncontrado == false) {
    http_response_code(404);
    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Dados nao encontrados"
    ]);
    flock($fp, LOCK_UN);
    fclose($fp);
}
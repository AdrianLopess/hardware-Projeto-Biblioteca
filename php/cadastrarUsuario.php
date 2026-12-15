<?php
header('Content-type: application/json; charset=utf-8');

require_once "config.php";

$nome = trim($_POST['cadNome'] ?? '');
$email = strtolower(trim($_POST['cadEmail'] ?? ''));
$senha = $_POST['cadSenha'] ?? '';

if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 6) {
    http_response_code(400);
    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Dados invalidos"
    ]);
    exit;
}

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

foreach ($usuarios as $usuario) {
    if ($usuario['email'] === $email) {
        flock($fp, LOCK_UN);
        fclose($fp);

        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Email ja cadastrado"
        ]);

        exit;
    }

}
$id = 1;

foreach ($usuarios as $usuario) {
    $id = max($id, $usuario['id'] + 1);
}

$novoUsuario = [
    "id" => $id,
    "nome" => $nome,
    "email" => $email,
    "senha" => password_hash($senha, PASSWORD_DEFAULT),
    "adm" => false,
    "emprestimos" => []
];
$usuarios[] = $novoUsuario;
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

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
session_regenerate_id(true);

$_SESSION['usuario_id'] = $id;
$_SESSION['usuario_nome'] = $nome;
$_SESSION['usuario_adm'] = $novoUsuario['adm'];

http_response_code(201);
echo json_encode([
    "sucesso" => true,
    "mensagem" => "Cadastro realizado com sucesso!",
    "adm" => $novoUsuario['adm']
]);
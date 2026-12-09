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
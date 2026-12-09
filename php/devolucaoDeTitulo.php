<?php
require_once "config.php";
header("Content-Type: application/json");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$id = $_SESSION['usuario_id'];
$idLivro = $_POST['id'];

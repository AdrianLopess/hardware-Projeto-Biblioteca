<?php
ini_set('session_use_strict_mode', '1');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => true,
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();
define('USUARIOS_JSON', __DIR__ . "/../private/usuarios.json");
define('TITULOS_JSON', __DIR__ . "/../private/titulos.json");
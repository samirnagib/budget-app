<?php
// src/bootstrap.php
// Inicia sessão, carrega classes e conecta ao banco

session_start();

// Faça o autoload manual das classes de src/
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Config.php';
require_once __DIR__ . '/Encryption.php';
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/User.php';
require_once __DIR__ . '/Budget.php';
require_once __DIR__ . '/Entry.php';
require_once __DIR__ . '/Report.php';

// Opcional: tratar exceções não capturadas
set_exception_handler(function($e){
    http_response_code(500);
    echo "<h1>Erro Interno</h1><p>".$e->getMessage()."</p>";
    exit;
});
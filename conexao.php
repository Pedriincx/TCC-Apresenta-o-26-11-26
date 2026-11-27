<?php

$servidor = "sql112.infinityfree.com";
$usuario = "if0_43513138";
$senha = "82028090pE";
$banco = "if0_43513138_workplace";

$conexao = new mysqli(
    $servidor,
    $usuario,
    $senha,
    $banco
);

if ($conexao->connect_error) {
    error_log($conexao->connect_error);
    die("Erro ao conectar ao banco de dados.");
}

$conexao->set_charset("utf8mb4");

?>
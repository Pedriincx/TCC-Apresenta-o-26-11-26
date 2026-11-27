<?php

session_start();

require_once "conexao.php";

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.html");
    exit;
}

// Recebe os dados
$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";
$tipo = $_POST["tipo"] ?? "";

// Função para retornar ao login com uma mensagem
function voltarLogin($erro, $tipo = "", $tipoReal = "") {
    $parametros = [
        "erro" => $erro,
        "tipo" => $tipo,
        "tipoReal" => $tipoReal
    ];

    header("Location: login.html?" . http_build_query($parametros));
    exit;
}

// Valida os campos
if (empty($email) || empty($senha)) {
    voltarLogin("campos_vazios", $tipo);
}

// Valida o tipo
if (!in_array($tipo, ["candidato", "empresa"], true)) {
    voltarLogin("tipo_invalido");
}

// Busca o usuário pelo e-mail
$sql = "SELECT ID_USUARIO, NOME, EMAIL, SENHA, TIPO_USUARIO
        FROM usuario
        WHERE EMAIL = ?
        LIMIT 1";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();

$resultado = $stmt->get_result();

// Verifica se o e-mail existe
if ($resultado->num_rows !== 1) {
    voltarLogin("email_nao_encontrado", $tipo);
}

$usuario = $resultado->fetch_assoc();

// Verifica se o tipo selecionado corresponde à conta
if ($usuario["TIPO_USUARIO"] !== $tipo) {
    voltarLogin(
        "tipo_incorreto",
        "",
        $usuario["TIPO_USUARIO"]
    );
}

// Verifica a senha
if (!password_verify($senha, $usuario["SENHA"])) {
    voltarLogin("senha_incorreta", $tipo);
}

// Cria a sessão
session_regenerate_id(true);

$_SESSION["id_usuario"] = $usuario["ID_USUARIO"];
$_SESSION["nome"] = $usuario["NOME"];
$_SESSION["tipo"] = $usuario["TIPO_USUARIO"];

$stmt->close();
$conexao->close();

// Login realizado
header("Location: index.php");
exit;

?>
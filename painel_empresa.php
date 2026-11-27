<?php
session_start();

require_once "conexao.php";

// Verifica se existe uma empresa conectada
if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.html");
    exit;
}

// Verifica se o usuário é uma empresa
if ($_SESSION["tipo"] !== "empresa") {
    header("Location: index.php");
    exit;
}

$idUsuario = $_SESSION["id_usuario"];

// Busca os dados da empresa
$sql = "SELECT NOME, EMAIL, TIPO_USUARIO
        FROM usuario
        WHERE ID_USUARIO = ?";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $idUsuario);
$stmt->execute();

$resultado = $stmt->get_result();
$empresa = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel da empresa | WorkPlace</title>
    <link rel="stylesheet" href="perfil.css">
</head>
<body>

    <main class="perfil-container">

        <h1>Painel da empresa</h1>
        <p class="subtitulo">Informações da sua conta no WorkPlace.</p>

        <section class="perfil-card">

            <h2>Dados da empresa</h2>

            <p>
                <strong>Nome:</strong>
                <?= htmlspecialchars($empresa["NOME"] ?? "") ?>
            </p>

            <p>
                <strong>E-mail:</strong>
                <?= htmlspecialchars($empresa["EMAIL"] ?? "") ?>
            </p>

            <p>
                <strong>Tipo:</strong> Empresa
            </p>

        </section>

        <a href="index.php" class="btn">Voltar ao início</a>

    </main>

</body>
</html>
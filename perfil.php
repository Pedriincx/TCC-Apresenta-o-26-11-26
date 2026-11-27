<?php
session_start();

require_once "conexao.php";

// Verifica se existe um usuário conectado
if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.html");
    exit;
}

// Verifica se é candidato
if ($_SESSION["tipo"] !== "candidato") {
    header("Location: index.php");
    exit;
}

$idUsuario = $_SESSION["id_usuario"];

// Busca os dados do usuário
$sql = "SELECT NOME, EMAIL, TIPO_USUARIO
        FROM usuario
        WHERE ID_USUARIO = ?";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $idUsuario);
$stmt->execute();

$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();

// Busca o currículo
$sqlCurriculo = "SELECT TITULO, RESUMO, EXPERIENCIA, FORMACAO
                 FROM curriculo
                 WHERE ID_USUARIO = ?
                 LIMIT 1";

$stmtCurriculo = $conexao->prepare($sqlCurriculo);
$stmtCurriculo->bind_param("i", $idUsuario);
$stmtCurriculo->execute();

$resultadoCurriculo = $stmtCurriculo->get_result();
$curriculo = $resultadoCurriculo->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu perfil | WorkPlace</title>
    <link rel="stylesheet" href="perfil.css">
</head>
<body>

    <main class="perfil-container">

        <h1>Meu perfil</h1>
        <p class="subtitulo">Seus dados profissionais no WorkPlace.</p>

        <section class="perfil-card">
            <h2>Dados da conta</h2>

            <p><strong>Nome:</strong>
                <?= htmlspecialchars($usuario["NOME"] ?? "") ?>
            </p>

            <p><strong>E-mail:</strong>
                <?= htmlspecialchars($usuario["EMAIL"] ?? "") ?>
            </p>

            <p><strong>Tipo:</strong> Candidato</p>
        </section>

        <section class="perfil-card">
            <h2>Meu currículo</h2>

            <?php if ($curriculo): ?>

                <p><strong>Título:</strong>
                    <?= htmlspecialchars($curriculo["TITULO"]) ?>
                </p>

                <p><strong>Resumo:</strong>
                    <?= htmlspecialchars($curriculo["RESUMO"]) ?>
                </p>

                <p><strong>Experiência:</strong>
                    <?= htmlspecialchars($curriculo["EXPERIENCIA"]) ?>
                </p>

                <p><strong>Formação:</strong>
                    <?= htmlspecialchars($curriculo["FORMACAO"]) ?>
                </p>

            <?php else: ?>

                <p>Você ainda não possui um currículo cadastrado.</p>

            <?php endif; ?>
        </section>

        <a href="index.php" class="btn">Voltar ao início</a>

    </main>

</body>
</html>
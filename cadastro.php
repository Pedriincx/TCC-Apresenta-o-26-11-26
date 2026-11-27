<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

require_once "conexao.php";

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cadastro.html");
    exit;
}

// Recebe os dados
$nome = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";
$tipo = $_POST["tipo"] ?? "";

// Função de redirecionamento
function voltarCadastro($erro, $nome = "", $email = "", $tipo = "") {
    $parametros = [
        "erro" => $erro,
        "nome" => $nome,
        "email" => $email,
        "tipo" => $tipo
    ];

    header("Location: cadastro.html?" . http_build_query($parametros));
    exit;
}

// Validações
if ($nome === "" || $email === "" || $senha === "") {
    voltarCadastro("campos_vazios", $nome, $email, $tipo);
}

if (!in_array($tipo, ["candidato", "empresa"], true)) {
    voltarCadastro("tipo_invalido", $nome, $email);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    voltarCadastro("email_invalido", $nome, $email, $tipo);
}

if (strlen($senha) < 6) {
    voltarCadastro("senha_curta", $nome, $email, $tipo);
}

try {

    // Verifica o e-mail
    $sql = "SELECT ID_USUARIO
            FROM usuario
            WHERE EMAIL = ?
            LIMIT 1";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $stmt->close();
        voltarCadastro("email_existente", $nome, $email, $tipo);
    }

    $stmt->close();

    // Criptografa a senha
    $senhaCriptografada = password_hash($senha, PASSWORD_DEFAULT);

    // Insere o usuário
    $sql = "INSERT INTO usuario
            (NOME, EMAIL, SENHA, TIPO_USUARIO)
            VALUES (?, ?, ?, ?)";

    $stmt = $conexao->prepare($sql);

    $stmt->bind_param(
        "ssss",
        $nome,
        $email,
        $senhaCriptografada,
        $tipo
    );

    $stmt->execute();

    $stmt->close();
    $conexao->close();

    header("Location: login.html?cadastro=sucesso");
    exit;

} catch (mysqli_sql_exception $e) {

    error_log("Erro no cadastro WorkPlace: " . $e->getMessage());

    header("Location: cadastro.html?erro=falha");
    exit;
}

?>
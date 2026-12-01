<?php
session_start();

if (isset($_SESSION["id_usuario"])) {
    header("Location: principal.php");
    exit;
}

$erro = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require "infra/conexao.php";
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";

    $stmt = $conexao->prepare("SELECT id_usuario, nome, senha FROM usuario WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $usuario = $stmt->get_result()->fetch_assoc();

    if ($usuario && password_verify($senha, $usuario["senha"])) {
        session_regenerate_id(true);
        $_SESSION["id_usuario"] = $usuario["id_usuario"];
        $_SESSION["nome"] = $usuario["nome"];
        $_SESSION["atividade"] = time();
        header("Location: principal.php");
        exit;
    }

    $erro = "Usuário ou senha inválidos";
} elseif (isset($_GET["expirada"])) {
    $erro = "Sessão expirada, faça login novamente";
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Clínica Bem Viver</title>
</head>
<body>
    <h1>Clínica Bem Viver</h1>
    <?php if ($erro !== "") { ?>
        <p><?= $erro ?></p>
    <?php } ?>
    <form method="post">
        <p><label>E-mail <input type="email" name="email" maxlength="100" required></label></p>
        <p><label>Senha <input type="password" name="senha" required></label></p>
        <button>Entrar</button>
    </form>
</body>
</html>

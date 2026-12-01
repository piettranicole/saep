<?php
require "../infra/sessao.php";
require "../infra/conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    voltar("../pacientes.php");
}

$nome = trim($_POST["nome"] ?? "");
$telefone = trim($_POST["telefone"] ?? "");
$data_nasc = trim($_POST["data_nasc"] ?? "");

if ($nome === "" || $telefone === "" || $data_nasc === "") {
    voltar("../pacientes.php", "Preencha todos os campos.");
}

try {
    $stmt = $conexao->prepare("INSERT INTO paciente (nome, telefone, data_nasc) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nome, $telefone, $data_nasc);
    $stmt->execute();
} catch (mysqli_sql_exception $erro) {
    voltar("../pacientes.php", "Não foi possível salvar. Confira os dados.");
}

voltar("../pacientes.php", "Registro cadastrado.");

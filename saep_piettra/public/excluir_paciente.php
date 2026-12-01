<?php
require "../infra/sessao.php";
require "../infra/conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    voltar("../pacientes.php");
}

$id = (int) ($_POST["id"] ?? 0);

try {
    $stmt = $conexao->prepare("DELETE FROM paciente WHERE id_paciente = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
} catch (mysqli_sql_exception $erro) {
    if ($erro->getCode() === 1451) {
        voltar("../pacientes.php", "Este paciente possui consultas e não pode ser excluído.");
    }
    voltar("../pacientes.php", "Não foi possível excluir o registro.");
}

voltar("../pacientes.php", $stmt->affected_rows ? "Registro excluído." : "Registro não encontrado.");

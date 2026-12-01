<?php
require "../infra/sessao.php";
require "../infra/conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    voltar("../consultas.php");
}

$id = (int) ($_POST["id"] ?? 0);

try {
    $stmt = $conexao->prepare("DELETE FROM consulta WHERE id_consulta = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
} catch (mysqli_sql_exception $erro) {
    voltar("../consultas.php", "Não foi possível excluir o registro.");
}

voltar("../consultas.php", $stmt->affected_rows ? "Registro excluído." : "Registro não encontrado.");

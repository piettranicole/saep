<?php
require "../infra/sessao.php";
require "../infra/conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    voltar("../medicos.php");
}

$id = (int) ($_POST["id"] ?? 0);

try {
    $stmt = $conexao->prepare("DELETE FROM medico WHERE id_medico = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
} catch (mysqli_sql_exception $erro) {
    if ($erro->getCode() === 1451) {
        voltar("../medicos.php", "Este médico possui consultas e não pode ser excluído.");
    }
    voltar("../medicos.php", "Não foi possível excluir o registro.");
}

voltar("../medicos.php", $stmt->affected_rows ? "Registro excluído." : "Registro não encontrado.");

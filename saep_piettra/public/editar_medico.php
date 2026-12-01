<?php
require "../infra/sessao.php";
require "../infra/conexao.php";

$id = (int) ($_GET["id"] ?? 0);
$stmt = $conexao->prepare("SELECT * FROM medico WHERE id_medico = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$registro = $stmt->get_result()->fetch_assoc();

if (!$registro) {
    voltar("../medicos.php", "Registro não encontrado.");
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar médico</title>
</head>
<body>
    <h1>Editar médico</h1>
    <form method="post" action="atualizar_medico.php">
        <input type="hidden" name="id" value="<?= $registro["id_medico"] ?>">
        <p><label>Nome <input type="text" name="nome" maxlength="100" value="<?= h($registro["nome"]) ?>" required></label></p>
        <p><label>CRM <input type="text" name="crm" maxlength="20" value="<?= h($registro["crm"]) ?>" required></label></p>
        <p><label>Especialidade <input type="text" name="especialidade" maxlength="60" value="<?= h($registro["especialidade"]) ?>" required></label></p>
        <button>Salvar</button>
    </form>
    <p><a href="../medicos.php">Voltar</a></p>
</body>
</html>

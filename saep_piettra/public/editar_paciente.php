<?php
require "../infra/sessao.php";
require "../infra/conexao.php";

$id = (int) ($_GET["id"] ?? 0);
$stmt = $conexao->prepare("SELECT * FROM paciente WHERE id_paciente = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$registro = $stmt->get_result()->fetch_assoc();

if (!$registro) {
    voltar("../pacientes.php", "Registro não encontrado.");
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar paciente</title>
</head>
<body>
    <h1>Editar paciente</h1>
    <form method="post" action="atualizar_paciente.php">
        <input type="hidden" name="id" value="<?= $registro["id_paciente"] ?>">
        <p><label>Nome <input type="text" name="nome" maxlength="100" value="<?= h($registro["nome"]) ?>" required></label></p>
        <p><label>Telefone <input type="tel" name="telefone" maxlength="20" value="<?= h($registro["telefone"]) ?>" required></label></p>
        <p><label>Data de nascimento <input type="date" name="data_nasc" value="<?= h($registro["data_nasc"]) ?>" required></label></p>
        <button>Salvar</button>
    </form>
    <p><a href="../pacientes.php">Voltar</a></p>
</body>
</html>

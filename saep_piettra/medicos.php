<?php
require "infra/sessao.php";
require "infra/conexao.php";
$registros = $conexao->query("SELECT * FROM medico ORDER BY nome");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Médicos</title>
</head>
<body>
    <h1>Médicos</h1>
    <p><a href="principal.php">Voltar ao início</a></p>
    <?php mensagem(); ?>
    <h2>Cadastrar médico</h2>
    <form method="post" action="public/cadastrar_medico.php">
        <p><label>Nome <input type="text" name="nome" maxlength="100" required></label></p>
        <p><label>CRM <input type="text" name="crm" maxlength="20" required></label></p>
        <p><label>Especialidade <input type="text" name="especialidade" maxlength="60" required></label></p>
        <button>Cadastrar</button>
    </form>
    <h2>Lista de médicos</h2>
    <table border="1">
        <tr><th>Nome</th><th>CRM</th><th>Especialidade</th><th>Ações</th></tr>
        <?php foreach ($registros as $registro) { ?>
            <tr>
                <td><?= h($registro["nome"]) ?></td>
                <td><?= h($registro["crm"]) ?></td>
                <td><?= h($registro["especialidade"]) ?></td>
                <td>
                    <a href="public/editar_medico.php?id=<?= $registro["id_medico"] ?>">Editar</a>
                    <form method="post" action="public/excluir_medico.php">
                        <input type="hidden" name="id" value="<?= $registro["id_medico"] ?>">
                        <button>Excluir</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>

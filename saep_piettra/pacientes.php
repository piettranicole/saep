<?php
require "infra/sessao.php";
require "infra/conexao.php";
$registros = $conexao->query("SELECT * FROM paciente ORDER BY nome");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Pacientes</title>
</head>
<body>
    <h1>Pacientes</h1>
    <p><a href="principal.php">Voltar ao início</a></p>
    <?php mensagem(); ?>
    <h2>Cadastrar paciente</h2>
    <form method="post" action="public/cadastrar_paciente.php">
        <p><label>Nome <input type="text" name="nome" maxlength="100" required></label></p>
        <p><label>Telefone <input type="tel" name="telefone" maxlength="20" required></label></p>
        <p><label>Data de nascimento <input type="date" name="data_nasc" required></label></p>
        <button>Cadastrar</button>
    </form>
    <h2>Lista de pacientes</h2>
    <table border="1">
        <tr><th>Nome</th><th>Telefone</th><th>Data de nascimento</th><th>Ações</th></tr>
        <?php foreach ($registros as $registro) { ?>
            <tr>
                <td><?= h($registro["nome"]) ?></td>
                <td><?= h($registro["telefone"]) ?></td>
                <td><?= h($registro["data_nasc"]) ?></td>
                <td>
                    <a href="public/editar_paciente.php?id=<?= $registro["id_paciente"] ?>">Editar</a>
                    <form method="post" action="public/excluir_paciente.php">
                        <input type="hidden" name="id" value="<?= $registro["id_paciente"] ?>">
                        <button>Excluir</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>

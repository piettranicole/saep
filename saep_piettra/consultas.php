<?php
require "infra/sessao.php";
require "infra/conexao.php";
$pacientes = $conexao->query("SELECT id_paciente, nome FROM paciente ORDER BY nome")->fetch_all(MYSQLI_ASSOC);
$medicos = $conexao->query("SELECT id_medico, nome FROM medico ORDER BY nome")->fetch_all(MYSQLI_ASSOC);
$registros = $conexao->query("SELECT consulta.*, paciente.nome AS paciente, medico.nome AS medico, medico.especialidade
    FROM consulta
    JOIN paciente ON paciente.id_paciente = consulta.id_paciente
    JOIN medico ON medico.id_medico = consulta.id_medico
    ORDER BY consulta.data_hora, consulta.id_consulta");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Consultas</title>
</head>
<body>
    <h1>Consultas</h1>
    <p><a href="principal.php">voltar ao início</a></p>
    <?php mensagem(); ?>
    <h2>Cadastrar consulta</h2>
    <form method="post" action="public/cadastrar_consulta.php">
        <p><label>Paciente
            <select name="id_paciente" required>
                <option value="">selecione</option>
                <?php foreach ($pacientes as $opcao) { ?>
                    <option value="<?= $opcao["id_paciente"] ?>"><?= h($opcao["nome"]) ?></option>
                <?php } ?>
            </select>
        </label></p>
        <p><label>Médico
            <select name="id_medico" required>
                <option value="">selecione</option>
                <?php foreach ($medicos as $opcao) { ?>
                    <option value="<?= $opcao["id_medico"] ?>"><?= h($opcao["nome"]) ?></option>
                <?php } ?>
            </select>
        </label></p>
        <p><label>data e hora <input type="datetime-local" name="data_hora" required></label></p>
        <p><label>motivo <input type="text" name="motivo" maxlength="150" required></label></p>
        <button>cadastrar</button>
    </form>
    <h2>Lista de consultas</h2>
        <tr><th>Paciente</th><th>Médico</th><th>Especialidade</th><th>Data e hora</th><th>Motivo</th><th>Ações</th></tr>
        <?php foreach ($registros as $registro) { ?>
            <tr>
                <td><?= h($registro["paciente"]) ?></td>
                <td><?= h($registro["medico"]) ?></td>
                <td><?= h($registro["especialidade"]) ?></td>
                <td><?= h($registro["motivo"]) ?></td>
                <td>
                    <a href="public/editar_consulta.php?id=<?= $registro["id_consulta"] ?>">Editar</a>
                    <form method="post" action="public/excluir_consulta.php">
                        <input type="hidden" name="id" value="<?= $registro["id_consulta"] ?>">
                        <button>Excluir</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>

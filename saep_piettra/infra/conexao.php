<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conexao = new mysqli("localhost", "root", "", "clinica_db");
$conexao->set_charset("utf8mb4");

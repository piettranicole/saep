<?php
require "infra/sessao.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    session_destroy();
    voltar("index.php");
}
voltar("principal.php");

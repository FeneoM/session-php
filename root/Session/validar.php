<?php
session_start();

$rc_correto = "26001";
$senha_correta = "Gato123";
$nome_usuario = "Gatinho Santos Barbosa";

$rc = $_POST["RC"];
$senha = $_POST["senha"];

if ($rc == $rc_correto && $senha == $senha_correta) {
    $_SESSION["nome"] = $nome_usuario;
    $_SESSION["rc"] = $rc;
    date_default_timezone_set("America/Sao_Paulo");
    $_SESSION["data_login"] = date("d/m/Y H:i:s");
    $_SESSION["inicio_sessao"] = time();

    header("Location: ../home.php");
    exit();
} else {
    header("Location: ./index.php?erro=1");
    exit();
}
?>
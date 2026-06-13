<?php
session_start();

if (!isset($_SESSION["rc"])) {
    header("Location: ./index.php");
    exit();
}

if (!isset($_SESSION["inicio_sessao"])) {
    session_destroy();
    header("Location: ./index.php");
    exit();
}

if (time() - $_SESSION["inicio_sessao"] > 180) {
    session_destroy();
    header("Location: ./index.php?expirou=1");
    exit();
}
?>
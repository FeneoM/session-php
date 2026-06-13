<?php include("./Session/proteger.php"); ?>

<?php
$tempo_restante = 180 - (time() - $_SESSION["inicio_sessao"]);
?>

<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Área do Aluno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="estilo.css">
</head>

<script>
    let tempo = <?php echo $tempo_restante; ?>;

    setInterval(function () {
        tempo--;

        document.getElementById("tempo").innerText = tempo;

        if (tempo <= 0) {
            window.location.href = "./Session/logout.php";
        }
    }, 1000);
</script>

<body>

<div class="container-fluid p-0">
    <header class="fundocabecalho border-bottom mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-between py-3 px-4">

            <div class="col-md-3 mb-2 mb-md-0">
                <img src="./assets/download-removebg-preview.png" alt="" width="125" height="80">
            </div>

            <ul class="nav col-12 col-md-auto mb-2 justify-content-center mb-md-0">
                <li class="nav-link px-2 link-secondary">Home</li>
                <li><a href="boletim.php" class="nav-link px-2" id="animacao">Boletim</a></li>
                <li><a href="aulas-do-dia.php" class="nav-link px-2" id="animacao">Aulas do dia</a></li>
                <li><a href="professores.php" class="nav-link px-2" id="animacao">Professores</a></li>
            </ul>

            <div class="d-flex col-md-3 text-end gap-4">
                <a>
                <strong>Tempo restante de sessão:</strong>
                <span id="tempo"><?php echo $tempo_restante; ?></span> 
                </a>
                <span class="me-3">RC: <?php echo $_SESSION["rc"]; ?></span>
                <a href="./Session/logout.php" class="btn btn-outline-primary me-2">Sair</a>
            </div>

        </div>
    </header>
</div>

<div class="container d-flex justify-content-center">
    <div class="card p-4 text-center" style="width: 100%; max-width: 450px;">

        <img src="./assets/gatito.avif" class="mx-auto mb-3" alt="Foto do aluno" width="120" height="160" style="object-fit: cover; border-radius: 8px;">

        <h2><?php echo $_SESSION["nome"]; ?></h2>

        <p><strong>RC:</strong> <?php echo $_SESSION["rc"]; ?></p>

        <p><strong>Ano escolar:</strong> 2º ano - NOTURNO</p>

        <p><strong>Curso:</strong> Desenvolvimento de Sistemas</p>

        <p><strong>Login realizado em:</strong> <?php echo $_SESSION["data_login"]; ?></p>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
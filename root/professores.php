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
                <li><a href="home.php" class="nav-link px-2" id="animacao">Home</a></li>
                <li><a href="boletim.php" class="nav-link px-2" id="animacao">Boletim</a></li>
                <li><a href="aulas-do-dia.php" class="nav-link px-2" id="animacao">Aulas do dia</a></li>
                <li class="nav-link px-2 link-secondary">Professores</li>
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

<div class="container">
    <table class="table table-striped table-bordered mx-auto">
    <thead>
        <tr>
            <th>Nome do professor</th>
            <th>Email do professor</th>
            <th>Site do professor</th>
        </tr>
    </thead>

    <tbody>
        <tr>
            <td>OSWALDO LUIZ PAQUIER BERTOLI</td>
            <td>oswaldo.bertoli@professor.cps.sp.gov.br</td>
            <td></td>
        </tr>

        <tr>
            <td>MATHEUS CALIXTO DE OLIVEIRA</td>
            <td>matheus.oliveira@professor.cps.sp.gov.br</td>
            <td></td>
        </tr>

        <tr>
            <td>WILLIANS SOUZA DE OLIVEIRA</td>
            <td>willians.oliveira@professor.cps.sp.gov.br</td>
            <td></td>
        </tr>

        <tr>
            <td>RODRIGO FERRAZ</td>
            <td>rodrigo.ferraz@professor.cps.sp.gov.br</td>
            <td></td>
        </tr>

        <tr>
            <td>CELSO APARECIDO DA COSTA</td>
            <td>celso.costa@professor.cps.sp.gov.br</td>
            <td><a href="http://www.profcelsocosta.com.br" target="_blank">www.profcelsocosta.com.br</a></td>
        </tr>

        <tr>
            <td>MEIRE MAMEDE</td>
            <td>meire.mamede@professor.cps.sp.gov.br</td>
            <td></td>
        </tr>

        <tr>
            <td>AMAURI RODRIGUES DE SOUZA</td>
            <td>amauri.souza@professor.cps.sp.gov.br</td>
            <td></td>
        </tr>

        <tr>
            <td>DIMORIE SILVA DE OLIVEIRA</td>
            <td>dimorie.oliveira@professor.cps.sp.gov.br</td>
            <td></td>
        </tr>

        <tr>
            <td>GRACE RODRIGUES COSTA</td>
            <td>grace.costa@professor.cps.sp.gov.br</td>
            <td></td>
        </tr>   
    </tbody>
</table>
</div>
</div>





   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>
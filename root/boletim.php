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
                <li class="nav-link px-2 link-secondary">Boletim</li>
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


<div class="container">
    <table class="table table-striped table-bordered mx-auto">
    <thead>
        <tr>
            <th>Componente Curricular</th>
            <th>Grupo</th>
            <th>C.H.</th>
            <th>Aulas Dadas</th>
            <th>Faltas</th>
            <th>Faltas permitidas</th>
            <th>% Freq. Atual</th>
            <th>% Freq. Total</th>

        </tr>
    </thead>

    <tbody>
        <tr>
            <td>Banco de dados II</td>
            <td>Grupo B</td>
            <td>80</td>
            <td>32</td>
            <td>0</td>
            <td>20</td>
            <td>100%</td>
            <td>100%</td>
        </tr>
         <tr>
            <td>Biologia</td>
            <td></td>
            <td>80</td>
            <td>32</td>
            <td>0</td>
            <td>20</td>
            <td>100%</td>
            <td>100%</td>
        </tr>
         <tr>
            <td>Desenvolvimento de Sistemas</td>
            <td>Grupo B</td>
            <td>120</td>
            <td>48</td>
            <td>0</td>
            <td>20</td>
            <td>100%</td>
            <td>100%</td>
        </tr>
         <tr>
            <td>Educação Física</td>
            <td></td>
            <td>80</td>
            <td>32</td>
            <td>0</td>
            <td>20</td>
            <td>100%</td>
            <td>100%</td>
        </tr>
         <tr>
            <td>Ética e Cidadania Organizacional</td>
            <td></td>
            <td>40</td>
            <td>17</td>
            <td>0</td>
            <td>10</td>
            <td>100%</td>
            <td>100%</td>
        </tr>
         <tr>
            <td>Física</td>
            <td></td>
            <td>80</td>
            <td>30</td>
            <td>0</td>
            <td>20</td>
            <td>100%</td>
            <td>100%</td>
        </tr>
         <tr>
            <td>Geografia</td>
            <td></td>
            <td>80</td>
            <td>30</td>
            <td>0</td>
            <td>20</td>
            <td>100%</td>
            <td>100%</td>
        </tr>
         <tr>
            <td>História</td>
            <td></td>
            <td>80</td>
            <td>34</td>
            <td>0</td>
            <td>20</td>
            <td>100%</td>
            <td>100%</td>
        </tr>
         <tr>
            <td>Língua Inglesa</td>
            <td></td>
            <td>80</td>
            <td>34</td>
            <td>0</td>
            <td>20</td>
            <td>100%</td>
            <td>100%</td>
        </tr>
         <tr>
            <td>Língua Portuguesa</td>
            <td></td>
            <td>80</td>
            <td>34</td>
            <td>0</td>
            <td>20</td>
            <td>100%</td>
            <td>100%</td>
        </tr>
         <tr>
            <td>Matemática</td>
            <td></td>
            <td>80</td>
            <td>34</td>
            <td>0</td>
            <td>20</td>
            <td>100%</td>
            <td>100%</td>
        </tr>
         <tr>
            <td>Programação de Aplicativos Mobile</td>
            <td>Grupo B</td>
            <td>80</td>
            <td>32</td>
            <td>0</td>
            <td>20</td>
            <td>100%</td>
            <td>100%</td>
        </tr>
         <tr>
            <td>Programação Web II</td>
            <td>Grupo B</td>
            <td>80</td>
            <td>32</td>
            <td>0</td>
            <td>20</td>
            <td>100%</td>
            <td>100%</td>
        </tr>
         <tr>
            <td>Quimíca</td>
            <td></td>
            <td>80</td>
            <td>34</td>
            <td>0</td>
            <td>20</td>
            <td>100%</td>
            <td>100%</td>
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
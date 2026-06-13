<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Área do Aluno</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

<div class="container d-flex flex-column align-items-center justify-content-center" style="min-height: 100vh;">
    <form method="POST" action="./Session/validar.php" class="p-4 border rounded bg-light" style="width: 100%; max-width: 400px;">
        <img class="mb-4" src="./assets/download-removebg-preview.png" alt="" width="300" height="210">

        <h1 class="h3 mb-3 fw-normal">Por favor, faça login</h1>

        <div class="form-floating">
            <input type="number" class="form-control" id="numberInput" placeholder="RC" name="RC">
            <label for="numberInput">Seu RC:</label>
        </div>

        <br>

        <div class="form-floating">
            <input type="password" class="form-control" id="floatingPassword" placeholder="Senha" name="senha">
            <label for="floatingPassword">Senha</label>
        </div>

        <div class="form-check text-start my-3">
            <input class="form-check-input" type="checkbox" value="remember-me" id="checkDefault">
            <label class="form-check-label" for="checkDefault">Lembrar-me</label>
        </div>

        <button class="btn btn-primary w-100 py-2" type="submit">Entrar</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
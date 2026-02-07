<?php
// 1. LÓGICA PHP (CONTROLLER)
// Verifica se o formulário foi enviado via POST
if ($_POST) {
    include_once 'Conexao.php';
    include_once 'Usuario.php';

    $database = new Conexao();
    $db = $database->getConnection();

    $usuario = new Usuario($db);

    // Pega os dados que vieram do formulário HTML
    $usuario->setNome($_POST['nome']);
    $usuario->setEmail($_POST['email']);
    $usuario->setSenha($_POST['senha']);
    $usuario->setCidade($_POST['cidade']);
    $usuario->setDtNascimento($_POST['dt_nascimento']);

    // Tenta cadastrar e cria uma mensagem para o usuário
    if($usuario->cadastrar()){
        $mensagem = "<div class='alert alert-success'>Usuário cadastrado com sucesso!</div>";
    } else {
        $mensagem = "<div class='alert alert-danger'>Erro ao cadastrar. O email pode já existir.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Agregador de Mídia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Crie sua conta</h4>
                    </div>
                    <div class="card-body">
                        
                        <?php if(isset($mensagem)) echo $mensagem; ?>

                        <form action="cadastro.php" method="POST">
                            <div class="mb-3">
                                <label for="nome" class="form-label">Nome Completo</label>
                                <input type="text" class="form-control" name="nome" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>

                            <div class="mb-3">
                                <label for="senha" class="form-label">Senha</label>
                                <input type="password" class="form-control" name="senha" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="cidade" class="form-label">Cidade</label>
                                    <input type="text" class="form-control" name="cidade">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="dt_nascimento" class="form-label">Data de Nascimento</label>
                                    <input type="date" class="form-control" name="dt_nascimento">
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Cadastrar</button>
                            </div>
                        </form>

                    </div>
                    <div class="card-footer text-center">
                        <small>Já tem uma conta? <a href="login.php">Faça Login</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
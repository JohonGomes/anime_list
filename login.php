<?php
// Lógica de Login
$mensagem = "";

if ($_POST) {
    include_once 'Conexao.php';
    include_once 'Usuario.php';

    $database = new Conexao();
    $db = $database->getConnection();
    $usuario = new Usuario($db);

    // Recebe os dados do formulário
    $usuario->setEmail($_POST['email']);
    $usuario->setSenha($_POST['senha']); // A senha aqui ainda é "texto puro"

    if($usuario->logar()){
        // Login com sucesso!
        session_start();
        $_SESSION['usuario_id'] = $usuario->getId();
        $_SESSION['usuario_nome'] = $usuario->getNome();
        
        // Redireciona para o dashboard
        header("Location: dashboard.php");
    } else {
        // Login falhou
        $mensagem = "<div class='alert alert-danger'>Email ou senha incorretos!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Agregador de Mídia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark d-flex align-items-center vh-100">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow-lg">
                    <div class="card-body p-5">
                        <h3 class="text-center mb-4">Bem-vindo de volta!</h3>
                        
                        <?php if($mensagem) echo $mensagem; ?>

                        <form action="login.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Senha</label>
                                <input type="password" name="senha" class="form-control" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Entrar</button>
                            </div>
                        </form>
                        
                        <div class="text-center mt-3">
                            <a href="cadastro.php">Não tem conta? Cadastre-se</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
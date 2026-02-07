<?php
// 1. Incluir nossos arquivos de classe
include_once 'Conexao.php';
include_once 'Usuario.php';

// 2. Instanciar o Banco de Dados e conectar
$database = new Conexao();
$db = $database->getConnection();

// Verifica se a conexão funcionou
if($db) {
    echo "Conexão com o banco: OK! <br>";
} else {
    echo "Falha na conexão com o banco. Pare por aqui.";
    exit;
}

// 3. Instanciar o objeto Usuário
$usuario = new Usuario($db);

// 4. Simular dados (como se alguém tivesse digitado no formulário)
// Mude o email se for rodar o teste mais de uma vez, pois ele é ÚNICO
$usuario->setNome("Jiraiya Sensei");
$usuario->setEmail("sabio_tarado@konoha.com"); 
$usuario->setSenha("senha123"); // A classe vai criptografar isso sozinha
$usuario->setCidade("Konoha");
$usuario->setDtNascimento("1960-11-11");

// 5. Tentar cadastrar
echo "Tentando cadastrar usuário... <br>";

if($usuario->cadastrar()){
    echo "✅ Sucesso! O usuário foi criado.";
} else {
    echo "❌ Erro! Não foi possível cadastrar.";
}
?>
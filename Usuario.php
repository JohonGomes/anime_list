<?php

class Usuario
{

    // Atributos privados (ninguém mexe diretamente)
    private $id;
    private $nome;
    private $email;
    private $senha;
    private $cidade;
    private $dt_nascimento;

    // Variavel para guardar a conexão com o banco
    private $conn;
    private $table_name = "usuarios";

    // Construtor: Quando criarmos um usuario, já passamos a conexão do banco para ele
    public function __construct($db)
    {
        $this->conn = $db;
    }

    // --- GETTERS E SETTERS ---

    // ID só tem GET (o banco define o ID, nós só lemos)
    public function getId()
    {
        return $this->id;
    }

    public function getNome()
    {
        return $this->nome;
    }
    public function setNome($nome)
    {
        // Exemplo de proteção: htmlspecialchars evita que alguém coloque código malicioso no nome
        $this->nome = htmlspecialchars(strip_tags($nome));
    }

    public function getEmail()
    {
        return $this->email;
    }
    public function setEmail($email)
    {
        $this->email = htmlspecialchars(strip_tags($email));
    }

    public function getSenha()
    {
        return $this->senha;
    }
    public function setSenha($senha)
    {
        // Importante: Aqui vamos criptografar a senha antes de guardar na variavel
        // O PASSWORD_DEFAULT gera um hash seguro
        $this->senha = password_hash($senha, PASSWORD_DEFAULT);
    }

    public function getCidade()
    {
        return $this->cidade;
    }
    public function setCidade($cidade)
    {
        $this->cidade = htmlspecialchars(strip_tags($cidade));
    }

    public function getDtNascimento()
    {
        return $this->dt_nascimento;
    }
    public function setDtNascimento($dt_nascimento)
    {
        $this->dt_nascimento = $dt_nascimento;
    }

    // --- AQUI ENTRARÁ O MÉTODO CADASTRAR ---
    // --- MÉTODO CADASTRAR ---
    public function cadastrar()
    {
        // 1. A Query SQL
        // Usamos :nome, :email, etc. como "apelidos" (placeholders) para os valores.
        // Isso é CRUCIAL para segurança contra hackers (SQL Injection).
        $query = "INSERT INTO " . $this->table_name . " 
                  (nome, email, senha, cidade, dt_nascimento) 
                  VALUES 
                  (:nome, :email, :senha, :cidade, :dt_nascimento)";

        // 2. Preparar a conexão
        $stmt = $this->conn->prepare($query);

        // 3. Vincular (Bind) os parâmetros
        // Aqui dizemos: "Onde tem :nome no SQL, coloque o valor de $this->nome"
        $stmt->bindParam(":nome", $this->nome);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":senha", $this->senha);
        $stmt->bindParam(":cidade", $this->cidade);
        $stmt->bindParam(":dt_nascimento", $this->dt_nascimento);

        // 4. Executar e verificar se deu certo
        if ($stmt->execute()) {
            return true; // Sucesso!
        } else {
            return false; // Deu erro
        }
    }
}

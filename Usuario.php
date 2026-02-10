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

public function setSenha($senha) {
        // CORREÇÃO: Não criptografamos aqui. Guardamos a senha "pura".
        $this->senha = $senha;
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
public function cadastrar() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (nome, email, senha, cidade, dt_nascimento) 
                  VALUES 
                  (:nome, :email, :senha, :cidade, :dt_nascimento)";

        $stmt = $this->conn->prepare($query);

        // CORREÇÃO: Criptografamos a senha AQUI, criando uma variável nova só para o banco
        $senha_criptografada = password_hash($this->senha, PASSWORD_DEFAULT);

        $stmt->bindParam(":nome", $this->nome);
        $stmt->bindParam(":email", $this->email);
        
        // Usamos a variável criptografada no bindParam
        $stmt->bindParam(":senha", $senha_criptografada);
        
        $stmt->bindParam(":cidade", $this->cidade);
        $stmt->bindParam(":dt_nascimento", $this->dt_nascimento);

        if($stmt->execute()) {
            return true;
        } else {
            return false;
        }
    }

    // --- MÉTODO LOGAR ---
    public function logar() {
        // 1. A Query: Buscamos id, nome e senha baseados no email
        $query = "SELECT id, nome, senha FROM " . $this->table_name . " WHERE email = :email LIMIT 1";

        $stmt = $this->conn->prepare($query);
        
        // Limpa e vincula o email
        $this->email = htmlspecialchars(strip_tags($this->email));
        $stmt->bindParam(":email", $this->email);
        
        $stmt->execute();

        // 2. Se encontrou 1 linha, verifica a senha
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Pega o hash que veio do banco
            $hash_do_banco = $row['senha'];

            // 3. Compara a senha digitada ($this->senha) com o hash
            if(password_verify($this->senha, $hash_do_banco)) {
                // Senha correta!
                // Vamos preencher o objeto com os dados que voltaram do banco
                $this->id = $row['id'];
                $this->nome = $row['nome'];
                return true;
            }
        }
        
        // Se chegou aqui, ou email não existe ou senha está errada
        return false;
    }
}

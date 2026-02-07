<?php
class Conexao {
    // Configurações do banco (Atributos privados para segurança)
    private $host = 'localhost';
    private $db_name = 'anime_list'; // <--- Vamos precisar mudar isso aqui
    private $username = 'root';
    private $password = ''; // Coloque a senha do seu MySQL aqui, se tiver
    public $conn;

    // Método para conectar
    public function getConnection() {
        $this->conn = null;

        try {
            // Tenta criar a conexão usando PDO
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            
            // Configura para o PHP avisar se houver erro no SQL
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
        } catch(PDOException $exception) {
            // Se der erro (ex: senha errada), cai aqui
            echo "Erro na conexão: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
?>
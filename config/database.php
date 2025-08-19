<?php
/**
 * Configurações do banco de dados
 */

class Database {
    private $host = 'localhost';
    private $db_name = 'campeonato_futbol';
    private $username = 'root';
    private $password = '';
    private $charset = 'utf8mb4';
    private $pdo;

    /**
     * Conectar ao banco de dados
     */
    public function connect(): PDO {
        if ($this->pdo === null) {
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset={$this->charset}";
            
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                $this->pdo = new PDO($dsn, $this->username, $this->password, $options);
            } catch (\PDOException $e) {
                throw new \PDOException('Erro na conexão com o banco de dados: ' . $e->getMessage());
            }
        }

        return $this->pdo;
    }

    /**
     * Fechar conexão
     */
    public function disconnect(): void {
        $this->pdo = null;
    }
}
?>


<?php

require_once __DIR__ . '/../Database.php';

    class Usuario { 
        //Atributos privados para garantir o encapsulamento
        private $nome;
        private $email;
        private $senha;

        //Construtor para inicializar os atributos  
        public function __construct($nome, $email, $senha) {
            $this->nome = $nome;
            $this->email = $email;
            $this->senha = $senha;
        }

        //Getters para acessar as propriedades de forma controlada
        public function getNome() {
            return $this->nome;
        }

        public function getEmail() {
            return $this->email;
        }

        public function getSenha(){
            return $this->senha;
        }

        //Salva o usuário no banco de dados usando PDO
        public function save(): bool {
            try {
                $pdo = Database::getConnection();
                $stmt = $pdo->prepare('INSERT INTO usuario (nome, email, senha) VALUES (:nome, :email, :senha)');
                return $stmt->execute([
                    ':nome' => $this->nome,
                    ':email' => $this->email,
                    ':senha' => $this->senha
                ]);
            } catch (PDOException $e) {
                return false;
            }
        }

    } 

?>


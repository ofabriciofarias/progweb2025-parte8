<?php

    class Usuario { 
        //Atrubutos privados para garantir o encapsulamento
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
            return $this->$senha;
        }

    } 

?>


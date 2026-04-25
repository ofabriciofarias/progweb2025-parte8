<?php

    class UsuarioController{

        //Exibe o formulário de inicial
        public function index(){
            //Limpa possíveis mensagens de erro anteriores da sessão
            $erro = $_SESSION['erro'] ?? null;
            unset($_SESSION['erro']);

            require '../src/Views/forms.php';
        }

        //Processa os dados enviados pelo formulário
        public function store(){
            if($_SERVER['REQUEST_METHOD'] === 'POST') {
                $nome = trim($_POST['nome'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $senha = trim($_POST['senha'] ?? '');
                

                //Validação simples dos dados
                if (empty($nome) || empty($email) || empty($senha)) {
                    $_SESSION['erro'] = "Todos os campos são obrigatórios.";
                    header("Location: index.php?action=index");
                    exit;
                }

                if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $_SESSION['erro'] = "Email inválido.";
                    header("Location: index.php?action=index");
                    exit;
                }

                //Instancia o Model (cria o objeto Usuario)
                $usuario = new Usuario($nome, $email, $senha);

                //Salva usando PDO no banco de dados
                if (!$usuario->save()) {
                    $_SESSION['erro'] = "Erro ao salvar no banco de dados.";
                    header("Location: index.php?action=index");
                    exit;
                }

                //Guarda o usuário na sessão para exibição após o cadastro
                $_SESSION['usuario'] = [
                    'nome' => $usuario->getNome(),
                    'email' => $usuario->getEmail(),
                    'senha' => $usuario->getSenha()
                ];

                //Redireciona para a página de sucesso
                header("Location: index.php?action=success");
                exit;
            }
        }

        //Exibe a tela com as opções após o cadastro
        public function success(){
            //Se não houver usuário na sessão, volta para o início
            if (!isset($_SESSION['usuario'])) {
                header("Location: index.php?action=index");
                exit;
            }

            require '../src/Views/success.php';
        }

        //Exibe os dados do usuário
        public function view(){
            //Se não houver usuário na sessão, volta para o início
            if (!isset($_SESSION['usuario'])) {
                header("Location: index.php?action=index");
                exit;
            }

            $usuario = $_SESSION['usuario'];
            require '../src/Views/viewData.php';    
        }

    }

?>
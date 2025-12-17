<?php
    //inclui o arquivo de conexão com o bando de dados
    include "database.php";

    //iniciar sessão
    session_start();

    //recuperar as informações do formulário enviadas via POST
    $login = $_POST['login_sge'];
    $password = $_POST['password_sge'];

    //desenvolvendo uma validação simples para os campos do formulário
    // a função empty verifica se a variável possui algum valor
    if(empty($login)){
        $_SESSION['mensagem'] = "Preencha o campo login!!!";
        header("Location: form_login.php");
    }
    elseif(empty($password)){
        $_SESSION['mensagem'] = "Preencha o campo password!!!";
        header("Location: form_login.php");
    }
    else{
        //Criar um SQL para validar login INSERT INTO `sge_login` (`id_login`, `login_sge`, `password_sge`, `profile_sge`) VALUES (NULL, 'adm', 'php123', 'adm'), (NULL, 'cliente', '123', 'cliente');
        $sql_login = "SELECT * FROM sge_login WHERE login_sge = '$login' AND password_sge = '$password'";
        
        //conectar ao banco de dados e executar o comando em SQL
        $dados_login_db = mysqli_query($conexao,$sql_login);

        //Converter os dados obtidos em um array associativo
        $dados_login = mysqli_fetch_array($dados_login_db);

        if($dados_login['login_sge'] == $login and $dados_login['password_sge'] == $password){

            //Criar um novo array com as informãções do usuário
            // => é atribuição
            $usuario = array("login" => $dados_login['login_sge'], "senha" => $dados_login["password_sge"], "perfil" => $dados_login['profile_sge']);

            //colocar o array gerado na sessão
            $_SESSION['usuario'] = $usuario;

            //Redirecionar para página de verificação
            header("Location: painel.php");
        }
        else{
            //Cirar uma mensagem na sessão informando que os dados de login são inválidos
            $_SESSION['mensagem'] = "Login ou senha inválidos";
            header("Location: form_login.php");
        }
    }

<?php

    //incluir o arquivo de conexão com o banco de dados

    include "database.php";

    //Receber os dados do formulário via POST
    
    $id_user = $_POST['id_user'];
    $nome_user = $_POST['nome_user'];
    $sobrenome_user = $_POST['sobrenome_user'];
    $email_user = $_POST['email_user'];
    $celular_user = $_POST['celular_user'];
    $cpf_user = $_POST['cpf_user'];
    $cep_user = $_POST['cep_user'];
    $bairro_user = $_POST['bairro_user'];
    $rua_user = $_POST['rua_user'];
    $complemento_user = $_POST['complemento_user'];

    //Criar a string em SQL para enviar as informações para o banco de dados


    $sql = "INSERT INTO sge_v2 (nome_user, sobrenome_user, email_user,celular_user,cpf_user,cep_user,bairro_user,rua_user,complemento_user)VALUES ('$nome_user', '$sobrenome_user','$email_user', '$celular_user','$cpf_user','$cep_user','$bairro_user','$rua_user','$complemento_user',)";

     //Conectar com o banco e informar a string em sql
     
    if(mysqli_query($conexao, $sql)){
        header("Location: listar_cadastro_user.php");
    }
    else{
        echo "falha ao cadastrar!";
    }
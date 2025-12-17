<?php 

//incluindo o arquivo de conexão com o meu BD

include "database.php";

//Metódo POST

$id_user = $_POST['id_user'];
$nome_user = $_POST['nome_user'];
$sobrenome_user = $_POST['sobrenome_user'];
$email_user = $_POST['email_user'];
$celular_user = $_POST['celular_aluno'];
$cpf_user = $_POST['cpf_user'];
$cep_user = $_POST['cep_user'];
$bairro_user = $_POST['bairro_user'];
$rua_user = $_POST['rua_user'];
$complemento_user = $_POST['complemento_user'];

//Criar a string em SQL para enviar as informações para o banco de dados


$sql_update = "UPDATE sge_v2

SET nome_user = '$nome_user',sobrenome_user = '$sobrenome_user', email_user = '$email_user', celular_user = '$celular_user', 
cpf_user = '$cpf_user', cep_user = '$cep_user', bairro_user = '$bairro_user', rua_user = '$rua_user', complemento_user = '$complemento_user'

WHERE sge_v2.id_user = '$id_user'";

//Conectar com o banco e informar a string em sql
 //Ocorrendo a confirmação da atualização o usuário é redireciona para página listar_aluno.php

     if(mysqli_query($conexao, $sql_update)){
    header("Location: listar_cadastro_user.php");
    }   
    else{
        echo "falha ao atualizar o cadastro!";
    }
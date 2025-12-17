<?php
    //Váriaveis com as configurações de conexão com o banco de dados
    $server_host = "localhost";
    $server_user = "root";
    $server_password = "";
    $database_name = "crudlucasfreitas";

    //declarando uma variável para receber a função de conexão com o banco de dados
    //a função mysql_connect necessita de 4 parámetros que estão nas variáveis acima
    $conexao = mysqli_connect($server_host,$server_user,$server_password,$database_name);
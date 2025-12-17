<?php
    //incluir o arquivo de conexão de dados -->
    include "database.php";

    // Segundo passo resgatar o id enviado pelo link da pagina-->
    $id_user = $_GET['id_user'];

    //criar as string de seleção de id
    $sql_excluir_id = "DELETE FROM sge_v2 WHERE sge_v2.id_aluno = '$id_aluno'";

    if(mysqli_query($conexao, $sql_excluir_id)){
        header("Location: listar_cadastro_user.php");
    }

    else{
        echo "falha ao excluir!";
    }
   
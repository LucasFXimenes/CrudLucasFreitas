<?php 
    include "header.php"; 
    //incluir o arquivo de conexão de dados -->
    include "database.php";

    // Segundo passo resgatar o id enviado pelo link da pagina-->
    $id_user = $_GET['id_user'];

    //criar as string de seleção de id
    $sql_por_id = "SELECT * FROM sge_v2 WHERE sge_v2.id_user = '$id_user'";

    //Executar a conexão com o bando de dados e executar o comando em SQL
    $dados_db_id = mysqli_query($conexao, $sql_por_id);

    //converter os dados obtidos em um array associativo
    $dados_id = mysqli_fetch_array($dados_db_id);
    
?>
    <h1>Atualização de dados :</h1>
    <p>Obs: Não deixar campos sem preenchimento</p><br>
    <p>EM INSTANTES SEUS DADOS SERÃO ATUALIZADOS!</p>

    <form action="atualizar_cadastro_user.php" method="POST">

    <!-- input do tipo hidden para ocultar do usuário o id-->
    <input type="hidden" name="id_user" value="<?php echo $dados_id['id_user']?>">
    <!-- não esquecer que o nome dentro da chave para realizar a impressão deve ser idêntico ao nome da coluna do banco de dado -->



        <label for="nome_user"></label>
        <input type="text" name="nome_user" id="nome_user" value="<?php echo $dados_id['nome_user']; ?>">

        <label for="sobrenome_user"></label>
        <input type="text" name="sobrenome_user" id="sobrenome_user" value="<?php echo $dados_id['sobrenome_user']; ?>">
        
        
        <label for="email_user"></label>
        <input type="email" name="email_user" id="email_user" value="<?php echo $dados_id['email_user']; ?>">

        <label for="celular_user"></label>
        <input type="text" name="celular_user" id="celular_user" value="<?php echo $dados_id['celular_user']; ?>">
        
        <label for="cpf_user"></label>
        <input type="text" name="cpf_user" id="cpf_user" value="<?php echo $dados_id['cpf_user']; ?>">
        
        <label for="cep_user"></label>
        <input type="text" name="cep_user" id="cep_user" value="<?php echo $dados_id['cep_user']; ?>">

        <label for="bairro_user"></label>
        <input type="text" name="bairro_user" id="bairro_user" value="<?php echo $dados_id['bairro_user']; ?>">

        
        <label for="rua_user"></label>
        <input type="text" name="rua_user" id="rua_user" value="<?php echo $dados_id['rua_user']; ?>">
        
        <label for="complemento_user"></label>
        <input type="text" name="complemento_user" id="complemento_user" value="<?php echo $dados_id['complemento_user']; ?>">

        <input type= "submit" value="atualizar cadastro user">

    </form>
    <br><br>

<?php include "footer.php"; ?>
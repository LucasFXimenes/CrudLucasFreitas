<?php
    //incluir o arquivo de conexão com o banco de dados
    include "database.php";
    include "header.php"; 
    //criando a string em sql para realizar a consulta
    $sql_listar = "SELECT * FROM sge_v2";
    //realiza a conexão com o banco, executa o comando em sql e armazena o resultado na variável
    $dados_db = mysqli_query($conexao,$sql_listar);
    
?>

    <h2>Lista de alunos cadastrados</h2>
    <table class="table table-striped"> 
        <thead>
            <tr>
                <th>Nome</th>
                <th>Sobreome</th>
                <th>Email</th>
                <th>Celular</th>
                <th>CPF</th>
                <th>CEP</th>
                <th>Bairro</th>
                <th>Rua</th>
                <th>Complemento</th>
                <th>Atualizar</th>
                <th>Excluir</th>
            </tr>
        </thead>
        <!-- corpo da tabela -->
        <tbody>
            <!-- a função do mysqli_fetch_array converte os valores obtidos do banco em um array associativo -->
        <?php while($dados = mysqli_fetch_assoc($dados_db)) { ?>
        <tr>
                <td><?php echo $dados['nome_user']; ?></td>
                <td><?php echo $dados['sobrenome_user']; ?></td>
                <td><?php echo $dados['email_user']; ?></td>
                <td><?php echo $dados['celular_user']; ?></td>
                <td><?php echo $dados['cpf_user']; ?></td>
                <td><?php echo $dados['cep_user']; ?></td>
                <td><?php echo $dados['bairro_user']; ?></td>
                <td><?php echo $dados['rua_user']; ?></td>
                <td><?php echo $dados['complemento_user']; ?></td>
                
                <td><a href="form_atualizar_cadastro_user.php?id_user=<?php echo $dados['id_user']?>">Atualizar</a></td>
                <td><a href="excluir_cadastro_user.php?id_user=<?php echo $dados['id_user']?>">Excluir</a></td>
                <!-- não esquecer de colocar o id aqui  !!!!!!!! -->
            </tr>
            <?php } ?>
        </tbody>
    </table>

<br><br>

<?php include "footer.php"; ?>
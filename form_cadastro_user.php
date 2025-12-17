<?php include "header.php"; ?>


    <form action="cadastro_user.php" method="POST">
        <label for="nome_user"></label>
        <input type="text" name="nome_user" id="nome_user" placeholder="Informe seu nome: ">

        <label for="sobrenome_user"></label>
        <input type="text" name="sobrenome_user" id="sobrenome_user" placeholder="Informe seu sobrenome: ">

        <label for="email_aluno"></label>
        <input type="text" name="email_aluno" id="email_aluno" placeholder="Informe seu email: ">

        <label for="celular_aluno"></label>
        <input type="text" name="celular_aluno" id="celular_aluno" placeholder="Informe seu telefone: ">

        <label for="cpf_user"></label>
        <input type="text" name="cpf_user" id="cpf_user" placeholder="Informe seu CPF: ">

        <label for="cep_user"></label>
        <input type="text" name="cep_user" id="cep_user" placeholder="Informe seu CEP: ">

        <label for="bairro_user"></label>
        <input type="text" name="bairro_user" id="bairro_user" placeholder="Informe seu bairro">

        <label for="rua_user"></label>
        <input type="text" name="rua_user" id="rua_user" placeholder="Informe sua rua: ">
        
        <label for="complemento_user"></label>
        <input type="text" name="complemento_user" id="complemento_user">
        
        <input type= "submit" value="Cadastrar usuario">
    </form>
    <br><br>

<?php include "footer.php"; ?>
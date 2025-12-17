<?php include "header.php"; ?>

<h2>Acessar Sistema de Gerenciamento Particular</h2>
<p>Informe os dados de login</p>

<form action="valida_login.php" method = "POST">
    <label for="login_sge">Login: </label>
    <input type="text" name="login_sge" id="login_sge">
    
    <label for="password_sge">Password:</label>
    <input type="password" name="password_sge" id="password_sge">
    
    <input type="submit" value="Acessar SGE">
</form>
<ul>
    <li><a href="#">Cadastrar novo usuário</a></li>
    <li><a href="#">Esqueceu sua senha</a></li>
</ul>

<?php
    //iniciar sessão no php
    session_start();

    //verificar se existe alguma mensagem na sessão
    if(isset($_SESSION['mensagem'])){

        $mensagem = $_SESSION['mensagem'];
    
        echo "<br><h3>" . $mensagem . "</h3><br><br>";

        unset($_SESSION['mensagem']);
    }

    include "footer.php";

    ?>
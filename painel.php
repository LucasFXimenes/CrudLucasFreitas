<?php
    include "header.php";

    //iniciar a sessão
    session_start();

    $usuario = $_SESSION['usuario'];

    if($usuario['perfil'] == "adm" ){
?>


    <h2>Projeto PHP - CRUD</h2>
    <p>Painel adminitrativo</p>

    <br><br>
    <h3>Seja bem-vindo você tem permissão de acesso: <?php echo $usuario['perfil'] ?></h3>

    <h5>Seja bem-vindo <?php echo $usuario['login'] ?></h5>
        <ul>
            <li><a href="index.php"><img src="img/icons/home.png" alt="Home">Home</a></li>
            <li><a href="listar_cadastro_user.php"><img src="img/icons/paper.png" alt="Lista">Lista de Cadastro</a></li>
            <li><a href="form_cadastro_user.php"><img src="img/icons/person.png" alt="Perfil">Cadastro de alunos</a></li>
        </ul>
    
<?php
    }
    else{
        echo "Você não tem permissão de acesso ao sistema ";
    }
?>    

<?php include "footer.php"; ?>
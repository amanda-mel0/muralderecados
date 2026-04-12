<?php
session_start();
include "../config/conexao.php";
if($_SERVER["REQUEST_METHOD"]=="POST"){
   
    $usuario = $_POST['email'];
    $senha = $_POST['senha'];

    $usuario = mysqli_real_escape_string($conn,$usuario);
    $senha =  mysqli_real_escape_string($conn,$senha);

    $sql = "SELECT * FROM usuario_login WHERE email = '$usuario' AND senha = '$senha'";
    $result = mysqli_query($conn,$sql);

    //verifica se usuario existe no banco
    if(mysqli_num_rows($result)>0){
        $_SESSION['usuario_login'] = $usuario;
        header("Location:../mural_recados.php");
    }else{
        echo "login invalido";
    }
}

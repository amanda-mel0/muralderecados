<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "gestao_escolar";
//criando o objeto da conexão
$conn = new mysqli($host,$user,$pass,$db,3306);

if(!$conn){
    die("Erro de Conexão: " . mysqli_connect_error());
}


?>
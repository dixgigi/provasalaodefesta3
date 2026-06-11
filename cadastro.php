<?php
$dbHost = 'localhost';
$dbUsername = 'root';
$dbPassword = '123456789';
$dbName = 'salaoalegria';

$conexao= new mysqli($dbHost,$dbUsername,$dbPassword,$dbName);
if ($conexao->connect_errno){
die("ERRO NA CONEXÃ:" . $conexao->connect_error);

}
$idusuario =$_POST['idusuario'];
$nome=$_POST['email'];
$telefone=$_POST['telefone'];
$senha=$_POST['senha'];
$sql= "INSERT INTO usuario (idusuario,email,telefone,senha) VALUES ('$idaluno','$nome','$telefone','$email','$endereco')";
if($conexao->query($sql)===TRUE){
    echo "Aluno Cadastrado com sucesso!!!";
}
else{
    echo "Erro ao Cadastrar: ". $conexao->error;
}
$conexao->close();
?>



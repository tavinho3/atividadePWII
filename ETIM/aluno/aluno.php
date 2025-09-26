<?php

require 'Aluno.class.php';
$aluno = new Aluno();

$nome = $_POST['nome'];
$rm = $_POST['rm'];
$email = $_POST['email'];
$cpf = $_POST['cpf'];



if (isset ($_POST['nome']) || isset ($_POST['email']) || isset ($_POST['rm']) || isset ($_POST['cpf'])){

    echo "<script>alert('digite todos os campos')</script>";

} else{
    
$con = $aluno->conectar();

if( $con ){
    $al = $aluno->consultar($email);
    
    if( !$al ){
        $aluno->cadastrar($rm, $nome, $email, $cpf);
    }else{
        echo"<script>alert('Esse aluno ja esta cadastrado')</script>";
    } 
}else{
    echo"<script>alert('Sem conexao com o banco. Tente mais tarde')</script>";
}
}
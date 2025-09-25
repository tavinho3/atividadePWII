<?php

require 'usuarios.php';

$sucesso = $usuario = new Usuario();

if ( $sucesso ){
    $user = $usuario->chkUser($_POST["email"]);
    if( $user = 0){
        $usuario->cadastrar($_POST["email"]);
        echo "cadastrado com sucesso";
    } else{
        echo "O usuario ja existe";
    }   
}else{
    echo "<h1>Erro ao conectar ao banco";
}
echo "<h1>";

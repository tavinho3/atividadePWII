<?php
session_start();

//criacao de uma sessao 
$_SESSION['nome'] = "Gustavo Santos";

header("location:pagina2.php");

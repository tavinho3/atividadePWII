<?php
class Usuario{
    private $id;
    private $nome;
    private $email;
    private $senha;
    private $pdo;

    
    
    function __construct(){
        $dns    = "mysql:dbname=usuariopwii;host=localhost";
        $dbUser = "root";
        $dbPass = "";

        try {
            $this->pdo = new PDO($dns, $dbUser, $dbPass);
            return true;
        } catch (\Throwable $th) {
            return false;
        }
    }

    function cadastrar($nome, $email, $senha){
        $sql = "INSERT INTO usuarios SET nome = :n, email = :e, senha = :s";

        
        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(":n", $nome);
        $stmt->bindValue(":e", $email);
        $stmt->bindValue(":s", $senha);

        $stmt->execute();
    }

    function chkUser($email){
        $sql= "SELECT * FROM usuarios WHERE email = :e " ;

        $stmt= $this->pdo->prepare($sql);

        $stmt->bindvalue(":e", $email);

        $stmt -> execute();


        return $stmt->rowCount() > 0;

    }


}

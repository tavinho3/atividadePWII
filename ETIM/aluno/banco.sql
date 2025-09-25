drop database etimpwiiAluno;

CREATE DATABASE etimpwiiAluno;
USE etimpwiiAluno;
CREATE TABLE aluno(
    id int primary key auto_increment,
    rm int not null,
    nome varchar(100) not null,
    email varchar(150)not null,
    senha varchar(32) not null, 
    cpf varchar(14) not null
);

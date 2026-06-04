SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

SET NAMES utf8;

create database BancoTeste;
Use BancoTeste;

create table if not exists infoUsers (
    id int not null auto_increment primary key,
    nome varchar(100) not null,
    CriacaoConta date not null,
    saldo decimal(10, 2) not null,
    fotoPerf varchar(50)

)default charset=utf8;

insert into `infoUsers`(`nome`, `CriacaoConta`, `saldo`, `nick`, `email`, `dataNasc`, `fotoPerf`) values
('Carlos', '2025-03-01', 250.90, 'CarlinApelao', 'carlosgoty1@gmail.com', '2001-09-11', 'iconePerfil.png')

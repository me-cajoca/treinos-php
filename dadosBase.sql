SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

SET NAMES utf8;

create database BancoTeste;
Use BancoTeste;

create table if not exists infoUsers (
    id int not null auto_increment primary key,
    nome varchar(100) not null,
    CriacaoConta date not null,
    saldo decimal(10, 2) not null,
    nick varchar(50) not null,
    email varchar(100) not null unique,
    dataNasc date,
    fotoPerf varchar(50),
    senha char(64) not null

)default charset=utf8;

insert into `infoUsers`(`nome`, `CriacaoConta`, `saldo`, `nick`, `email`, `dataNasc`, `fotoPerf`, `senha`) values
('Carlos', '2025-03-01', 250.90, 'CarlinApelao', 'carlosgoty1@gmail.com', '2001-09-11', 'iconePerfil.png', '$2y$10$eX1hQm9vZ3l0a2V5c2FtcGxlS2V5u8p9mQ8a8QxvYpZk1l2m3n4o5p')

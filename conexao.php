<?php
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $host = "localhost";
    $root = "bancoteste";
    $user = "root";
    $senha = "";

    try{
        $conexao = new mysqli($host, $user, $senha, $root);
        $conexao->set_charset("utf8");
    } catch(Exception $e){
        throw new Exception("Problemac de conexão: <br>". $e->getMessage());
    }

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inserir</title>
    <link rel="stylesheet" href="css\bootstrap.min.css">
    <style>
        body{
            background-color:  rgb(16, 20, 32);
        }
        .formComponet{
            flex-direction: column;
            color: beige;
        }
        .caixa{
            height: 500px;
            width: 40%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            border-radius: 20px;
            
        }
        .container{
            height: 100vh;
            align-items: center;
            justify-content: center;
            display: flex;
            flex-direction: column;
        }
        h2{
            color: beige;
        }
    </style>
</head>
<body>
    
    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            try {
                include "conexao.php";
                // recuperando 
                $avancar = false;
                $nome = $_POST['nome'];
                $saldo = 0;
                $nickname = $_POST['nick'];
                $email = $_POST['email'];
                $datanasc = $_POST['data'];
                $target_dir = "img/";
                $target_file = $target_dir . basename($_FILES["foto"]["name"]);
                $arquivo = basename($_FILES["foto"]["name"]);

                // criando a linha de INSERT
                $criacaoConta = 'now()';
                $sql = "insert into infoUsers (nome, CriacaoConta, saldo, nick, email, dataNasc, fotoPerf) values ('$nome', NOW(), $saldo, '$nickname', '$email', '$datanasc', '$arquivo')";
                $resultado = $conexao->query($sql);

                if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
                    $mensagem =  "The file ". htmlspecialchars( basename( $_FILES["foto"]["name"])). " has been uploaded.";
                } else {
                    $mensagem="Sorry, there was an error uploading your file.";
                }

                $avancar = true;

                echo <<<ALERT
                    <div class="alert alert-info container alert-dismissible fade show" role="alert">
                        <h2>
                            Cadastrado com sucesso! <br>
                        </h2>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        <a href="index.php" class="btn btn-primary">Voltar</a>
                    </div>\n
                ALERT;
            } catch (Exception $e) {
                echo <<<ALERT
                    <div class="alert alert-danger container alert-dismissible fade show" role="alert">
                        <h2>Aconteceu um erro:<br>
                            {$e->getMessage()}
                        </h2>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        <a href="index.php" class="btn btn-primary">Voltar</a>
                    </div>\n
                ALERT;
            }
            if ($avancar)
            {
                header("Location: menu.php");
            }

        }
    ?>
<div class="container">
    <div class="caixa" style="background-color: rgb(37, 44, 68);">

        <h2 class="mt-3 mb-1">Página de cadastro</h2>
        
            <form name="Ususário" action="index.php" method="post" enctype="multipart/form-data" style="width: 80%;">
                <div class="formComponet mb-2">
                    <label for="Nome" class="form-label">Nome</label>
                    <input type="text" class="form-control " name="nome" required="required">
                </div>
                <div class="formComponet mb-2">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" required="required">
                </div>
                <div class="formComponet mb-2">
                    <label for="nick" class="form-label">Nick</label>
                    <input type="text" class="form-control" name="nick" required="required">
                </div>
                <div class="formComponet mb-2">
                    <label for="data" class="form-label">Data de Nascimento</label>
                    <input type="date" class="form-control" name="data" required="required"accept="image/*">
                </div>
                <div class="formComponet mb-2">
                    <label for="foto" class="form-label">Foto de perfil</label>
                    <input type="file" class="form-control" name="foto" required="required">
                </div>
                <div>
                    <button class="btn btn-primary" type="submit">Cadastrar</button>
                </div>
            </form>
       
    </div>
</div>
</body>
</html>
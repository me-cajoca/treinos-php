<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        .foto{
            height: 50px;
        }
    </style>
</head>
<body>
    <main>

    
        
        <h2>Menu de teste</h2>
        <div class="row">
				<div class="col-4">
					<a href="cadastro.php" class="btn btn-primary">Incluir</a>
				</div>
			</div>
        <?php

            include "conexao.php";
            $sql = "select * from infousers order by id";
            $query = $conexao->query($sql);

            echo <<<SLA
                <table class="table table-info table-hover">
                    <tr>
                        <th width="30px">Id</th>
                        <th width="100px">Código</th>
                        <th width="250px">Produto</th>
                        <th width="100px">Valor</th>
                        <th width="200px">Foto</th>
                    </tr>\n
            SLA;

            while ($dados = mysqli_fetch_array($query)) {
				echo "<tr>\n";
				echo "<td class=\"centraliza\">{$dados['id']}</td>\n";
				echo "<td>" . $dados['nome'] . "</td>\n";
				echo "<td>" . $dados['CriacaoConta'] . "</td>\n";
				echo "<td> R$ " . number_format($dados['saldo'], 2, ",", ".") . "</td>\n";
				// buscando a na pasta imagem

                if (empty($dados['fotoPerf'])) {
					$imagem = "SemImagem.png";
				} else {
					$imagem = $dados['fotoPerf'];
				}
				
				//$id_del = $dados['id'];
				$id = base64_encode($dados['id']);
				echo "<td>\n
					    <img src=\"img/$imagem\" class=\"foto img-thumbnail shadow\" >\n
					</td>\n";
			
			}

            echo "</table>";
        ?>
        <h3>Informações dos usuários</h3>

    </main>
    
</body>
</html>
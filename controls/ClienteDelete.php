<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deletar Cliente</title>
    <link rel="stylesheet" href="../view/style.css">
</head>
<body>
    <section>
        <?php 

            

            if(!empty($_GET['id'])) {

                include_once('Conexao.php');

                $id = $_GET['id'];

                $slqSelect = "SELECT * FROM clientes WHERE id=$id";

                $result = $conexao->query($slqSelect);

                if($result->num_rows > 0){

                    $sqlDelete = "DELETE FROM clientes WHERE id='$id'";
                    $resultDelete = $conexao->query($sqlDelete);
        }
    }

            echo "Cliente deletado com sucesso"
        ?>

    <button onclick="window.location.href='../view/ListaCliente.php'">Voltar para a Lista</button>

    </section>
</body>
</html>
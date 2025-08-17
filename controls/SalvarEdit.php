<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salvar Edit</title>
    <link rel="stylesheet" href="../view/style.css">
</head>
<body>
    <section>
        <?php 

            include_once('Conexao.php');

            if(isset($_POST['atualizar'])) {

                $id = $_POST['id'];
                $nome = $_POST["nome"];
                $email = $_POST["email"];
                $telefone = $_POST["telefone"];

                $sqlUpdate = "UPDATE clientes SET nome='$nome', email='$email', telefone='$telefone'
                WHERE id='$id'";

                $result = $conexao->query($sqlUpdate);
            }

            echo "Lista Atualizada com sucesso"
        ?>

    <button onclick="window.location.href='../view/ListaCliente.php'">Voltar para a Lista</button>

    </section>
</body>
</html>
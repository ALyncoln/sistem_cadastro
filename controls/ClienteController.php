<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controller</title>
    <link rel="stylesheet" href="../view/style.css">
</head>
<body>
    <section>
        <?php 
        // Verificação de envio do cadastro
        /*
            if(isset($_POST["btn"])) {
                echo "deu bom";
            } else {
                echo "deu ruim";
            }
        */

        // Inserção dos dados no servidor
        
        include_once('./Conexao.php');

        $nome = $_POST["nome"];
        $email = $_POST["email"];
        $telefone = $_POST["telefone"];

        $sql = "INSERT INTO `clientes`
        (`nome`, `email`, `telefone`) 
        VALUES ('$nome','$email','$telefone')";
        
        // Visualição do cadastramento

        $primeiroNome = explode(" ", $nome)[0];

        if (mysqli_query($conexao, $sql)) {
            echo "$primeiroNome cadastrado com sucesso";
        } else {
            echo "Erro ao tentar cadastrar $primeiroNome";
        }
        
        ?>

        <button onclick="window.location.href='../view/index.php'">Voltar para a página inicial</button>

    </section>
</body>
</html>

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
        
        if(!empty($_GET['id'])) {

        include_once('./Conexao.php');

        $id = $_GET['id'];

        $slqSelect = "SELECT * FROM clientes WHERE id=$id";

        $result = $conexao->query($slqSelect);

        if($result->num_rows > 0){

            while($user_data = mysqli_fetch_assoc($result)) {

                $nome = $user_data["nome"];
                $email = $user_data["email"];
                $telefone = $user_data["telefone"];
            }
            
        } else {
            header('Location: ../view/index.php');
        }
        
        }        
        ?>

        <button onclick="history.back()">Voltar para a lista</button>
    </section>

    <section>
        <header>
            <h2>Atualizar Clientes</h2>
        </header>

        <form action="../controls/SalvarEdit.php" method="post">

        <input type="hidden" name="id" value="<?php echo $id ?>">
        
        <input type="text" name="nome" placeholder="Atualize o nome..." min="1" max="100" value="<?php echo $nome ?>">

        <input type="email" name="email" placeholder="Atualize o email..." value="<?php echo $email ?>">

        <input type="text" name="telefone" placeholder="Atualize o telefone..." max="15" value="<?php echo $telefone ?>">

        <input type="submit" value="Atualizar" name="atualizar" id="atualizar">

</body>
</html>

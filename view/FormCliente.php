<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar clientes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <!-- Cadastramento de Clientes -->
    <section>
        <header>
            <h2>Cadastrar Clientes</h2>
        </header>

        <form action="../controls/ClienteController.php" method="post">

        <input type="text" name="nome" placeholder="Insira seu nome..." min="1" max="100" required>

        <input type="email" name="email" placeholder="Insira seu email..." required>

        <input type="text" name="telefone" placeholder="Insira seu telefone..." max="15" required>

        <input type="submit" value="Cadastrar" name="btn">

        <button onclick="window.location.href='index.php'">Voltar para a página inicial</button>
        </form>
    </section>
</body>
</html>
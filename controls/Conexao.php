<?php 
// Conexão com o servidor
$dbnome = "localhost";
$dbuser = "root";
$dbsenha = "";
$dbserver = "cadastro_clientes";

$conexao = mysqli_connect($dbnome, $dbuser, $dbsenha, $dbserver);

// Verifica se a conexão foi bem sucedida
/*
if ( $conexao ) {
    echo "Conectado";
}else {
    echo "Erro";
}
*/

?>
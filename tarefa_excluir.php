<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>T :: Excluir</title>
</head>
<body>
    <?php
//Inclue as referencias para o BD e o CSS
include "referencias.php";

//Capturar do FRONT quem é o ID que vai ser removido
$id = $_POST["txtId"];

//Construir a estrutura do comando DELETE
$sql = "DELETE FROM tarefa WHERE id = ?";

//Criar objeto comando associado a conexão de dados 
$comando =$conexao->prepare($sql);

//Associar cada parametro do comando sql com as variáveis
$comando->bind_param("i",$id);

//Executar comando no banco de dados

if($comando->execute())
{
    echo "<h1> Tarefa removida!</h1>";
}
else
{
    echo "<h1> Não foi possivel remover a tarefa! </h1>";
}

?>
</body>
</html>
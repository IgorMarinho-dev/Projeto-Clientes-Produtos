<?php
    require_once "config.inc.php";
    $id = $_GET['id'];
    $sql = "SELECT * FROM produtos WHERE id = '$id'";
    $resultado = mysqli_query($conexao, $sql);
    if(mysqli_num_rows($resultado) > 0){
        $produto = mysqli_fetch_array($resultado);


?>

<h2>Editar Produto</h2>
<form action="?pg=produtos-alterar" method="post">
    <input type="hidden" name="id" value="<?=$produto['id']?>">
    <label>Nome:</label>
    <input type="text" name="nome" value="<?=$produto['nome']?>" required><br>
    <label>Descrição:</label>
    <textarea name="descricao" rows="4" cols="50"><?=$produto['descricao']?></textarea><br>
    <label>Preço:</label>
    <input type="number" name="preco" step="0.01" value="<?=$produto['preco']?>" required><br>
    <label>Estoque:</label>
    <input type="number" name="estoque" value="<?=$produto['estoque']?>" required><br>

    <input type="submit" value="Alterar produto">
</form>

<?php
    }else{
        echo "<h2>Nenhum produto encontrado!</h2>";
    }
?>
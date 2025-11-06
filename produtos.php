<?php

    require_once "admin/config.inc.php";

    $sql = "SELECT * FROM produtos";
    $resultado = mysqli_query($conexao, $sql);

    if(mysqli_num_rows($resultado) > 0){

    echo "<h1>Produtos</h1>";
?>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Produto</th>
            <th>Descrição</th>
            <th>Preço</th>
            <th>Estoque</th>
        </tr>
    </thead>
    <tbody>
    <?php
        while($dados = mysqli_fetch_array($resultado)){
    ?>
        <tr>
            <td><?=$dados['nome']?></td>
            <td><?=$dados['descricao']?></td>
            <td>R$ <?=number_format($dados['preco'], 2, ',', '.')?></td>
            <td><?=$dados['estoque']?></td>
        </tr>
    <?php
        }
    ?>
    </tbody>
</table>
<?php
    }else{
        echo "<h2>Nenhum produto cadastrado no momento.</h2>";
    }
<?php

    require_once "config.inc.php";

    echo "<a href='?pg=produtos-form'>Cadastrar produto</a>";

    echo "<h1>Lista de produtos</h1>";

    $sql = "SELECT * FROM produtos";
    $resultado = mysqli_query($conexao, $sql);

    if(mysqli_num_rows($resultado) > 0){
        while($dados = mysqli_fetch_array($resultado)){
            echo "ID: ".$dados['id']."<br>";
            echo "Nome: ".$dados['nome']."<br>";
            echo "Descrição: ".$dados['descricao']."<br>";
            echo "Preço: R$ ".number_format($dados['preco'], 2, ',', '.')."<br>";
            echo "Estoque: ".$dados['estoque']."<br>";
            echo " <a href='?pg=produtos-form-alterar&id=$dados[id]'>Editar</a>";
            echo "| <a href='?pg=produtos-excluir&id=$dados[id]'>Excluir</a>";
            echo "<hr>";
        }
    }else{
        echo "<h3>Nenhum produto cadastrado!</h3>";
    }
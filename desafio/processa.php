<?php
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $nome = $_POST['nome'];
        $idade = $_POST['idade'];
        $interesse = $_POST['possueInteresse'];

        if($interesse == "positivo"){
            echo "Parabéns! Sua inscrição no evento foi confirmada.";
        }
        elseif($interesse == "negativo"){
            echo "Que pena! Talvez na próxima você participe...";
        }else{
            echo "Selecione o seu interesse!";
            echo "<a href='index.php'>Voltar</a>";
        }
    }
    else{
        echo "Dados não enviado!";
        echo "<a href='index.php'>Voltar</a>";
    }
?>
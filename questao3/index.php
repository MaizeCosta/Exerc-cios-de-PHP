<?php
    $idade = 20;

    if($idade < 12){
        echo "Criança";
    } else if($idade >= 12 && $idade <= 17){
        echo "Adolecente";
    } else {
        echo "Adulto";
    }
?>
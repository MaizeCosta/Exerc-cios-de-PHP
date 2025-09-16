<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desafio</title>
</head>
<body>
    <form action="processa.php" method="post">
    <label for="nome">Nome:</label>
    <input type="text" id= "nome" name="nome" required>
    <br>
    <label for="idade">Idade:</label>
    <input type="number" id="idade" name="idade" required>
    <br>
    <label for="">Possue interesse?</label>
    <select name="possueInteresse">
        <option value="">Escolha uma opção</option>
        <option value="positivo">Sim</option>
        <option value="negativo">Não</option>
    </select>
    <br>
    <button type="submit">Enviar</button>
    </form>
</body>
</html>
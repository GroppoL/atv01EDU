<?php
require_once "Aluno.php";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de aluno</title>
    <link rel="stylesheet" href="./style/style.css">
</head>
<body>
    <h1>Cadastro de Aluno</h1>
    <form action="" method="POST">

    <label for="nome">Nome: </label>
    <input type="text" id="nome" name="nome" required> 
    <br>
    <label for="cidade">Cidade: </label>
    <input type="text" id="cidade" name="cidade" required> 
    <br>
    <label for="bairro">Bairro: </label>
    <input type="text" id="bairro" name="bairro" required> 
    <br>
    <label for="curso">Curso: </label>
        <select name="curso" required>
            <option value="Informática para Internet">Informatica para Internet</option>
            <option value="Desenvolvimento para Sistema">Desenvolvimento para Sistema</option>
            <option value="Front-end">Front-end</option>
            <option value="Back-end">Back-end</option>
        </select>
    <input type="submit" value="Cadastrar">

    </form>
    
</body>
</html>
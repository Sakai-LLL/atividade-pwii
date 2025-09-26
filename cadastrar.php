<?php
require 'Aluno.class.php';

$aluno = new Aluno();

if(!$aluno->conectar()){
    echo "<h1>Banco indisponível. Tente mais tarde</h1>";
    exit;
}

$msg = "";

if(isset($_POST['submit'])){
    $rm = $_POST['rm'];
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $cpf = $_POST['cpf'];

    if($aluno->cadastrar($rm, $nome, $email, $cpf)){
        $msg = "Cadastro realizado com sucesso!";
    } else {
        $msg = "Erro ao cadastrar.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastrar</title>
  <link rel="stylesheet" href="css/cadastro.css">
</head>
<body>
  <div class="background"></div>

  <div class="container">
    <h2>Cadastrar</h2>
    <form method="POST" action="">
      <label for="nome">Nome:</label>
      <input type="text" id="nome" name="nome" required>

      <label for="email">Email:</label>
      <input type="email" id="email" name="email" required>

      <label for="rm">Rm:</label>
      <input type="text" id="rm" name="rm" required>

      <label for="cpf">Cpf:</label>
      <input type="text" id="cpf" name="cpf" required>

      <input type="submit" name="submit" value="Cadastrar">
    </form>
  </div>
</body>
</html>

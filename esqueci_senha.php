<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Recuperar Senha</title>
</head>
<body>

<h2>Recuperar senha</h2>

<form action="enviar-codigo.php" method="post">
  <input type="email" name="email" placeholder="Digite seu e-mail" required>
  <button type="submit">Enviar código</button>
</form>

<?php if (isset($_GET['enviado'])) { ?>
  <p>Enviamos um código de recuperação para o email cadastrado.</p>
  <a href="redefinir-senha.php">Já tenho o código</a>
<?php } ?>

</body>
</html>

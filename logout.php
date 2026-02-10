<?php
session_start();

// apaga todas as variáveis da sessão
session_unset();

// destrói a sessão
session_destroy();

// redireciona para o login
header("location: login.php");
exit;

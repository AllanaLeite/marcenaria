<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmar Código</title>
    <link rel="stylesheet" href="style_login.css">
</head>

<body>


    <div class="login-container">
        <h2>Confirmar Código</h2>
        <form id="codigoForm">
            <label for="email">E-mail:</label>
            <input type="email" id="email" required>

            <label for="codigo">Código recebido:</label>
            <input type="text" id="codigo" required>

            <label for="novaSenha">Nova senha:</label>
            <input type="password" id="novaSenha" required>

            <button type="submit">Atualizar senha</button>
        </form>

        <p id="mensagem"></p>
        <p><a href="login.php">Voltar ao login</a></p>
    </div>

    <script>
        const codigoForm = document.getElementById("codigoForm");
        const mensagem = document.getElementById("mensagem");

        codigoForm.addEventListener("submit", function (e) {
            e.preventDefault();

            const email = document.getElementById("email").value;
            const codigo = document.getElementById("codigo").value;
            const novaSenha = document.getElementById("novaSenha").value;

            const users = JSON.parse(localStorage.getItem("users")) || [];
            const user = users.find(u => u.email === email);

            if (user) {
                if (user.codigoRecuperacao == codigo) {
                    user.senha = novaSenha;
                    delete user.codigoRecuperacao; // remove o código após uso
                    localStorage.setItem("users", JSON.stringify(users));
                    mensagem.innerHTML = "Senha atualizada com sucesso! <a href='login.php'>Clique aqui para logar</a>";
                    mensagem.style.color = "green";
                } else {
                    mensagem.textContent = "Código incorreto!";
                    mensagem.style.color = "red";
                }
            } else {
                mensagem.textContent = "E-mail não encontrado!";
                mensagem.style.color = "red";
            }
        });
    </script>

</body>

</html>
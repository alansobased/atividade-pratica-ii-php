<?php
session_start();

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $senha = $_POST["senha"];

    if ($email == "alan@email.com" && $senha == "Alan123") {
        $_SESSION["usuario"] = "Alan";
        header("Location: feed.php");
        exit();

    } elseif($email == "emilly@email.com" && $senha == "Emilly123") {
        $_SESSION["usuario"] = "Emilly";
        header("Location: feed.php");
        exit();
    } else {
        $erro = "Email ou senha inválidos!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Login</title>
</head>
<body>
    <form method="POST" autocomplete="off" class="bg-white p-6 rounded-xl shadow-md w-96 mx-auto mt-20">
    
    <h2 class="text-2xl font-bold mb-4 text-center">Login</h2>

    <?php if ($erro): ?>
        <p class="text-red-500"><?= $erro ?></p>
    <?php endif; ?>

    <input type="email" name="email" placeholder="Email" required
        class="w-full border p-2 mb-3 rounded">

    <input type="password" name="senha" placeholder="Senha" required
        class="w-full border p-2 mb-3 rounded">

    <button class="w-full bg-green-500 text-white p-2 rounded">
        Entrar
    </button>

    <p class="text-sm mt-3 text-center">
        Não tem conta? <a href="cadastro.php" class="text-blue-500">Cadastre-se</a>
    </p>

</form>
</body>
</html>
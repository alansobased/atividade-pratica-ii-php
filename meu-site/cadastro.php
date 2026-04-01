<?php
$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $username = $_POST["username"];
    $email = $_POST["email"];
    $senha = $_POST["senha"];
    $confirmar = $_POST["confirmar"];
    $data = $_POST["data"];
    $genero = $_POST["genero"];

    // validando
    if (empty($nome) || empty($username) || empty($email) || empty($senha)) {
        $erro = "Preencha todos os campos!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "Email inválido!";
    } elseif (strlen($senha) < 6 || !preg_match('/[A-Z]/', $senha) || !preg_match('/[0-9]/', $senha)) {
        $erro = "Senha fraca! Precisa de 6+ caracteres, 1 maiúscula e 1 número.";
    } elseif ($senha !== $confirmar) {
        $erro = "As senhas não coincidem!";
    } elseif (empty($data)) {
        $erro = "Data inválida!";
    } elseif (!in_array($genero, ["Feminino", "Masculino", "Outro"])) {
        $erro = "Gênero inválido!";
    } else {
        header("Location: index.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Cadastro</title>
</head>
<body class="bg-gray-100 flex justify-center items-center min-h-screen">

<form method="POST" autocomplete="off" class="bg-white p-6 rounded-xl shadow-md w-96">
    <h2 class="text-xl font-bold mb-4">Cadastro</h2>

    <?php if ($erro): ?>
        <p class="text-red-500"><?= $erro ?></p>
    <?php endif; ?>

    <input name="nome" placeholder="Nome completo" class="w-full border p-2 mb-2" value="<?= $_POST['nome'] ?? '' ?>">
    <input name="username" placeholder="Username" class="w-full border p-2 mb-2" value="<?= $_POST['username'] ?? '' ?>">
    <input name="email" placeholder="Email" class="w-full border p-2 mb-2" value="<?= $_POST['email'] ?? '' ?>">

    <input type="password" name="senha" placeholder="Senha" class="w-full border p-2 mb-2">
    <input type="password" name="confirmar" placeholder="Confirmar senha" class="w-full border p-2 mb-2">

    <input type="date" name="data" class="w-full border p-2 mb-2">

    <select name="genero" class="w-full border p-2 mb-2">
        <option value="">Selecione</option>
        <option>Feminino</option>
        <option>Masculino</option>
        <option>Outro</option>
    </select>

    <button class="w-full bg-blue-500 text-white p-2 rounded">Cadastrar</button>
</form>

</body>
</html>

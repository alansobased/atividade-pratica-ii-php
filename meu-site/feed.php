<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

function coracao($curtiu, $curtidas) {
  return '
  <button class="flex items-center gap-2 hover:text-gray-900">
    <svg width="24" height="24"
      class="'.($curtiu ? 'text-red-600' : 'text-gray-600').'"
      fill="'.($curtiu ? 'currentColor' : 'none').'"
      stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
    </svg>
    <span>'.$curtidas.'</span>
  </button>';
}

function comentario($comentarios){
    return '
    <button class="flex items-center gap-2 hover:text-gray-900">
        <svg width="24" height="24" viewbox="0 0 24 24" fill="none" stroke="currentColor"
        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
        </svg>
        <span>'.$comentarios.'</span>
    </button>';
}

function criarPost($p, $index) {
    $curtiu = in_array($_SESSION["usuario"], $p["usuarios_curtiram"]);

    return '
    <section class="space-y-6 p-1">
        <div class="bg-white p-6 rounded-xl shadow-md">
            <div class="flex items-center gap-3 mb-4">
                <img src="img/user' . $p["usuario"] . '.jpeg" class="w-12 h-12 rounded-full">
                <div>
                    <strong>
                        <label class="block font-semibold">' . $p["usuario"] . '</label>
                    </strong>
                    <label class="block text-gray-500 text-sm">@' . $p["usuario"] . '.tech</label>
                </div>
            </div>

            <label class="block mb-4">
                ' . htmlspecialchars($p["texto"], ENT_QUOTES, 'UTF-8') . '
            </label>

            <div class="flex gap-6 text-gray-600">
                <form method="POST">
                    <input type="hidden" name="curtir" value="' . $index . '">
                    ' . coracao($curtiu, $p["curtidas"]) . '
                </form>
                ' . comentario($p["comentarios"]) . '
            </div>
        </div>
    </section>';
}


if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit();
}

if (!isset($_SESSION["posts"])) {
    $_SESSION["posts"] = [];
}

if (isset($_POST["post"])) {
    $texto = trim($_POST["post"]);

    if (!empty($texto)) {
        $_SESSION["posts"][] = [
            "usuario" => $_SESSION["usuario"],
            "texto" => $texto,
            "curtidas" => 0,
            "comentarios" => 0,
            "usuarios_curtiram" => []
        ];
    }

    header("Location: feed.php");
    exit();
}

if(isset($_POST["sair"])){
    header("Location: logout.php");
    exit();
}

if (isset($_POST["curtir"])) {
    $i = $_POST["curtir"];
    $usuario = $_SESSION["usuario"];

    if (in_array($usuario, $_SESSION["posts"][$i]["usuarios_curtiram"])) {
        // deslike
        $key = array_search($usuario, $_SESSION["posts"][$i]["usuarios_curtiram"]);
        unset($_SESSION["posts"][$i]["usuarios_curtiram"][$key]);
        $_SESSION["posts"][$i]["curtidas"]--;
    } else {
        // like
        $_SESSION["posts"][$i]["usuarios_curtiram"][] = $usuario;
        $_SESSION["posts"][$i]["curtidas"]++;
    }
    header("Location: feed.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Rede social</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="bg-gray-100">

    <div class="grid grid-cols-4 min-h-screen">

        
        <nav class="bg-white shadow-md col-span-1 p-6">
            <!-- usei a IA do canva pra gerar esses svgs dos icons -->
            <ul class="space-y-3">

                <li>
                    <a href="feed.php">
                    <button name="inicio" class="nav-item group">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Início</span>
                    </button>
                    </a>
                </li>

                <li>
                    <button name="pesquisa" class="nav-item group">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <span>Pesquisa</span>
                    </button>
                </li>

                <li>
                    <button name="novapostagem" class="nav-item group">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Nova Postagem</span>
                    </button>
                </li>

                <li>
                    <button name="perfil" class="nav-item group">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>Perfil</span>
                    </button>
                </li>

                <li>
                    <form method="POST">
                        <button name="sair" class="nav-item group">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" 
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
                            class="icon icon-tabler icons-tabler-outline icon-tabler-logout">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" /><path d="M9 12h12l-3 -3" /><path d="M18 15l3 -3" /></svg>
                            <span>Sair</span>
                        </button>
                    </form>
                </li>
            </ul>
                
        </nav>
        


        <main class="col-span-3 p-8">

            <section class="bg-white p-6 rounded-xl shadow-md mb-6">
                <div class="flex items-center gap-4">
                    <img src=<?= '"img/user' . $_SESSION["usuario"] . '.jpeg"'?> class="w-20 h-20 rounded-full" alt="Usuário">
                    <div>
                        <label class="block font-bold text-xl"><?=$_SESSION["usuario"]?></label>
                        <label class="block text-gray-500"><?="@" . $_SESSION["usuario"] . ".tech"?></label>
                    </div>
                    <button class="ml-auto bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                        Editar Perfil
                    </button>
                </div>

                <form method="POST" autocomplete="off" class="mt-6 flex gap-4">
                    <input name="post" type="text" placeholder="O que você está pensando?" class="flex-1 border rounded-lg p-2">
                    <button class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">
                        Postar
                    </button>
                </form>
            </section>

            <?php foreach (array_reverse($_SESSION["posts"], true) as $index => $p): ?>
                <?= criarPost($p, $index); ?>
            <?php endforeach; ?>
        </main>
    </div>

</body>

</html>
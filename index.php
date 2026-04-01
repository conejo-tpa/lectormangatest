<?php
$mangas = array_diff(scandir("mangas"), ['.', '..']);

$generoFiltro = $_GET['genero'] ?? null;
$busqueda = isset($_GET['buscar']) ? strtolower($_GET['buscar']) : "";

$listaFinal = [];

foreach ($mangas as $manga) {

    $infoPath = "mangas/$manga/info.json";

    if (file_exists($infoPath)) {
        $info = json_decode(file_get_contents($infoPath), true);
        $generos = $info['generos'] ?? [];
    } else {
        $generos = [];
    }

    $coincideGenero = !$generoFiltro || in_array($generoFiltro, $generos);
    $coincideBusqueda = !$busqueda || strpos(strtolower($manga), $busqueda) !== false;

    if ($coincideGenero && $coincideBusqueda) {
        $listaFinal[] = $manga;
    }
}

// 🔥 ACA VA (FUERA DEL FOREACH)
if ($busqueda && empty($listaFinal)) {
    header("Location: 404.php?busqueda=" . urlencode($busqueda));
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Lunarians Scan</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="navbar">

    <div class="nav-left">
        <a href="index.php" class="logo">Lunarians Scan</a>

        <div class="menu">
            <a href="index.php">Inicio</a>

            <div class="menu-item">
                <span onclick="toggleGenres()">Géneros</span>

                <div class="dropdown" id="genresDropdown">
                    <a href="index.php?genero=accion">Acción</a>
                    <a href="index.php?genero=comedia">Comedia</a>
                    <a href="index.php?genero=romance">Romance</a>
                    <a href="index.php?genero=fantasia">Fantasía</a>
                    <a href="index.php?genero=drama">Drama</a>
                </div>
            </div>

            <a href="https://discord.gg/9a38mY5UWb" target="_blank">Discord</a>
        </div>
    </div>

    <!-- BUSCADOR -->
    <form method="GET" class="search">
        <input 
            type="text" 
            name="buscar" 
            placeholder="Buscar manga..." 
            value="<?= htmlspecialchars($busqueda) ?>"
        >

        <?php if ($generoFiltro): ?>
            <input type="hidden" name="genero" value="<?= $generoFiltro ?>">
        <?php endif; ?>
    </form>

</div>

<?php if ($busqueda): ?>
    <p style="padding:10px;">
        Resultados para: <b><?= htmlspecialchars($busqueda) ?></b>
    </p>
<?php endif; ?>

<?php if (empty($listaFinal)): ?>
    <p style="padding:20px;">No se encontraron mangas 😢</p>
<?php endif; ?>

<div class="content">
    <div class="grid">
    <?php foreach ($listaFinal as $manga): ?>
        <a class="card" href="manga.php?manga=<?= urlencode($manga) ?>">
            <img class="cover" src="mangas/<?= $manga ?>/portada.png">
            <div class="title"><?= str_replace("-", " ", $manga) ?></div>
        </a>
    <?php endforeach; ?>
    </div>
</div>

<script>
function toggleGenres() {
    const menu = document.getElementById("genresDropdown");
    menu.classList.toggle("active");
}
</script>

<script>
document.addEventListener("click", function(e) {
    const menu = document.getElementById("genresDropdown");
    const button = document.querySelector(".menu-item span");

    if (!button.contains(e.target) && !menu.contains(e.target)) {
        menu.classList.remove("active");
    }
});
</script>

</body>
</html>
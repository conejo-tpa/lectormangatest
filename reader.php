<?php
$manga = $_GET['manga'];
$cap = $_GET['cap'];

$dir = "mangas/$manga/$cap";
$files = array_diff(scandir($dir), ['.', '..']);
natsort($files);
$pages = array_values($files);

$allChapters = array_filter(
    array_diff(scandir("mangas/$manga"), ['.', '..']),
    fn($c) => is_dir("mangas/$manga/$c")
);

sort($allChapters);
$index = array_search($cap, $allChapters);

$prev = $allChapters[$index - 1] ?? null;
$next = $allChapters[$index + 1] ?? null;
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Lector</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="navbar">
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

    <a href="discord.gg/9a38mY5UWb">Discord</a>
</div>

    <div class="search">
        <input placeholder="Buscar...">
    </div>
</div>


<div class="topbar"><?= "$manga - $cap" ?></div>

<div class="nav prev" onclick="prev()">⬅️</div>
<div class="nav next" onclick="next()">➡️</div>

<div class="reader" id="reader">
<?php foreach ($pages as $img): ?>
    <div class="page">
        <img src="mangas/<?= $manga ?>/<?= $cap ?>/<?= $img ?>">
    </div>
<?php endforeach; ?>
</div>

<div class="nav-buttons">

    <?php if ($prev): ?>
        <a class="prev-btn" href="reader.php?manga=<?= $manga ?>&cap=<?= $prev ?>">
            ⬅️ Anterior
        </a>
    <?php endif; ?>

    <?php if ($next): ?>
        <a class="next-btn" href="reader.php?manga=<?= $manga ?>&cap=<?= $next ?>">
            Siguiente ➡️
        </a>
    <?php endif; ?>

</div>

<script>
const reader = document.getElementById("reader");

function next() {
    reader.scrollBy({ left: window.innerWidth, behavior: 'smooth' });
}

function prev() {
    reader.scrollBy({ left: -window.innerWidth, behavior: 'smooth' });
}

document.addEventListener("keydown", e => {
    if (e.key === "ArrowRight") next();
    if (e.key === "ArrowLeft") prev();
});

<div class="end-nav">

<?php if ($next): ?>
    <a class="next-btn" href="reader.php?manga=<?= $manga ?>&cap=<?= $next ?>">
        ➡️ Leer siguiente capítulo
    </a>
<?php else: ?>
    <p>✔ Último capítulo disponible</p>
<?php endif; ?>

</div>

</script>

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

<script>
(function() {
    const reader = document.getElementById("reader");

    reader.addEventListener("scroll", () => {
        // tu código
    });
})();
</script>

</body>
</html>
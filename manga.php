<?php
$manga = $_GET['manga'];
$path = "mangas/$manga";

$chapters = array_filter(
    array_diff(scandir($path), ['.', '..']),
    fn($c) => is_dir("$path/$c")
);

sort($chapters);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title><?= $manga ?></title>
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


<div class="content">

<?php
$descFile = "mangas/$manga/descripcion.txt";
$descripcion = file_exists($descFile) ? file_get_contents($descFile) : "Sin descripción disponible.";
?>

<?php
$infoPath = "mangas/$manga/info.json";
$generos = [];

if (file_exists($infoPath)) {
    $info = json_decode(file_get_contents($infoPath), true);
    $generos = $info['generos'] ?? [];
}

$descFile = "mangas/$manga/descripcion.txt";
$descripcion = file_exists($descFile) ? file_get_contents($descFile) : "Sin descripción.";
?>

<div class="header">
    <img src="mangas/<?= $manga ?>/portada.png">

    <div>
        <h2><?= str_replace("-", " ", $manga) ?></h2>

        <div class="tags">
            <?php foreach ($generos as $g): ?>
                <a href="index.php?genero=<?= $g ?>" class="tag <?= $g ?>">
                    <?= $g ?>
                </a>
            <?php endforeach; ?>
        </div>

        <p class="desc">
            <?= nl2br($descripcion) ?>
        </p>
    </div>
</div>

<?php foreach ($chapters as $cap): ?>
    <div class="chapter">
        <a href="reader.php?manga=<?= $manga ?>&cap=<?= $cap ?>" style="color:white;text-decoration:none;">
            <?= str_replace("-", " ", $cap) ?>
        </a>
    </div>
<?php endforeach; ?>

<?php
$infoPath = "mangas/$manga/info.json";
$generos = [];

if (file_exists($infoPath)) {
    $info = json_decode(file_get_contents($infoPath), true);
    $generos = $info['generos'] ?? [];
}
?>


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
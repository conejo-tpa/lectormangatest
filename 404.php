<?php
$busqueda = $_GET['busqueda'] ?? null;
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Página no encontrada</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="error-container">

    <h1>Página no encontrada</h1>

    <?php if ($busqueda): ?>
        <p>No encontramos resultados para:</p>
        <h2><?= htmlspecialchars($busqueda) ?></h2>
    <?php endif; ?>

    <img src="404.png" alt="404">

    <br>

    <a href="index.php" class="next-btn">⬅️ Volver al inicio</a>

</div>

</body>
</html>
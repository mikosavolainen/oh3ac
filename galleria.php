<?php
// Määritellään kansiopolku
$baseDir = 'images/galleria/'; // Varmista, että tämä polku on oikein!
$folders = [];

if (is_dir($baseDir)) {
    foreach (scandir($baseDir) as $folder) {
        if ($folder !== '.' && $folder !== '..') {
            $folders[$folder] = $baseDir . $folder;
        }
    }
}

// Tarkistetaan, näytetäänkö tietty kansio
$viewFolder = isset($_GET['folder']) ? $_GET['folder'] : null;
$validFolder = null;

if ($viewFolder) {
    $path = realpath($baseDir . $viewFolder);
    if ($path && strpos($path, realpath($baseDir)) === 0 && is_dir($path)) {
        $validFolder = $path;
    }
}
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <title>Valokuvia - OH3AC</title>
    <link rel="stylesheet" href="styles/styles.css">
</head>
<body>
<?php include 'components/header.php'; ?>

<div class="galleria-container content-container">

<?php if (!$validFolder): ?>
    <!-- Etusivu - listataan kansiot -->
    <h1>Kuvagalleriat</h1>
    <div class="gallery-grid">
        <?php foreach ($folders as $name => $path): 
            $cover = file_exists($path . '/cover.jpg') ? $path . '/cover.jpg' : 'images/default_cover.jpg';
        ?>
            <div class="folder-card">
                <a href="?folder=<?= urlencode($name) ?>">
                    <img src="<?= htmlspecialchars($cover) ?>" alt="<?= htmlspecialchars($name) ?>">
                    <h3><?= htmlspecialchars(ucfirst($name)) ?></h3>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

<?php else: ?>
    <!-- Yksittäisen kansion kuvat -->
    <h1><?= htmlspecialchars(basename($validFolder)) ?></h1>
    <a href="galleria.php" class="back-link">← Takaisin</a>
    <div class="image-gallery">
        <?php
        $images = glob($validFolder . '/*.{jpg,jpeg,png,gif}', GLOB_BRACE);
        if (empty($images)): ?>
            <p>Ei kuvia tässä kansiossa.</p>
        <?php else:
            foreach ($images as $image):
                $relativePath = str_replace($_SERVER['DOCUMENT_ROOT'], '', $image);
        ?>
            <img src="<?= htmlspecialchars($relativePath) ?>" alt="Kuva">
        <?php endforeach; endif; ?>
    </div>
<?php endif; ?>

</div>

<?php include 'components/footer.php'; ?>
</body>
</html>
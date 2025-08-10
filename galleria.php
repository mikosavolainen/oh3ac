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

<head>
    <title>Valokuvat - OH3AC</title>
</head>
<body>

<?php include 'components/header.php';?>

<div class="gallery-container">

<?php if (!$validFolder): ?>
    <!-- Etusivu - listataan kansiot -->
    <h1>Kuvagalleriat</h1>
    <div class="gallery-grid">
        <?php foreach ($folders as $name => $path): 
            $cover = file_exists($path . '/cover.jpg') ? $path . '/cover.jpg' : (file_exists($path . '/cover.JPG') ? $path . '/cover.JPG' : 'images/default_cover.jpg');
        ?>
            <div class="gallery-folder">
                <a href="?folder=<?= urlencode($name) ?>">
                    <img src="<?= htmlspecialchars($cover) ?>" alt="<?= htmlspecialchars($name) ?>" class="cover-image">
                    <h2><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $name))) ?></h2>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

<?php else: ?>
    <!-- Yksittäisen kansion kuvat -->
    <div class="image-gallery-page">
        <h1><?= htmlspecialchars(ucfirst(str_replace('_', ' ', basename($validFolder)))) ?></h1>
        <a href="galleria.php" class="back-link">← Takaisin</a>
        <div class="image-gallery">
            <?php
            $images = glob($validFolder . '/*.{jpg,jpeg,png,gif,JPG,JPEG,PNG,GIF}', GLOB_BRACE);
            if (empty($images)): ?>
                <p>Ei kuvia tässä kansiossa.</p>
            <?php else:
                foreach ($images as $image):
                    // Create a relative path for the image src
                    $relativePath = $baseDir . basename($validFolder) . '/' . basename($image);
            ?>
                <img src="<?= htmlspecialchars($relativePath) ?>" alt="Kuva">
            <?php endforeach; endif; ?>
        </div>
    </div>
<?php endif; ?>

</div>

<?php include 'components/footer.php';?>

</body>
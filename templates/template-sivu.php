<?php chdir(dirname(__DIR__)); ?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Poista noindex ja base href kun kopioit sivun juureen -->
    <meta name="robots" content="noindex, nofollow">
    <base href="../">
    <title>OH3AC – Sivun otsikko</title>
    <meta name="description" content="REPLACE: Lyhyt kuvaus sivusta.">
    <link rel="icon" type="image/x-icon" href="./images/Logot/oh3ac5.ico">
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="stylesheet" href="styles/templates.css">
</head>
<body>
    <?php include 'components/header.php'; ?>

    <main class="tpl-main content-container">
        <!-- REPLACE: Vaihda otsikko ja sisältö -->
        <h1 class="tpl-page-title">Sivun otsikko</h1>
        <p class="tpl-lead">Lyhyt johdantoteksti sivulle.</p>

        <div class="tpl-split" style="margin-top: 1.5rem;">
            <div class="tpl-prose">
                <h2>Alaotsikko</h2>
                <p>Kirjoita tähän sivun pääteksti. Voit lisätä uusia kappaleita tai listoja tarpeen mukaan.</p>
                <p>
                    <a href="index.php" class="tpl-btn tpl-btn-primary">Esimerkkipainike</a>
                </p>
            </div>
            <div>
                <!-- REPLACE: Korvaa oikealla <img>-elementillä -->
                <div class="tpl-media-placeholder tpl-aspect-4-3" role="img" aria-label="Kuvapaikka">
                    <i class="fa fa-image" aria-hidden="true"></i>
                    <span>Kuvapaikka (4:3)</span>
                </div>
            </div>
        </div>
    </main>

    <?php include 'components/footer.php'; ?>
</body>
</html>

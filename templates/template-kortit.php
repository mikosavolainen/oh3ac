<?php chdir(dirname(__DIR__)); ?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Poista noindex ja base href kun kopioit sivun juureen -->
    <meta name="robots" content="noindex, nofollow">
    <base href="../">
    <title>OH3AC – Korttisivun otsikko</title>
    <meta name="description" content="REPLACE: Lyhyt kuvaus sivusta.">
    <link rel="icon" type="image/x-icon" href="./images/Logot/oh3ac5.ico">
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="stylesheet" href="styles/templates.css">
</head>
<body>
    <?php include 'components/header.php'; ?>

    <main class="tpl-main content-container">
        <!-- REPLACE: Vaihda otsikko ja kortit -->
        <h1 class="tpl-page-title">Korttisivun otsikko</h1>
        <p class="tpl-lead">Lyhyt kuvaus sivun korteista tai nostoista.</p>

        <div class="tpl-grid tpl-grid-3" style="margin-top: 1.5rem;">
            <article class="tpl-card">
                <h3>Kortti 1</h3>
                <p>Lyhyt kuvaus ensimmäisestä aiheesta.</p>
                <div class="tpl-card-footer">
                    <a href="about.php" class="tpl-btn tpl-btn-primary">Lue lisää</a>
                </div>
            </article>

            <article class="tpl-card">
                <h3>Kortti 2</h3>
                <p>Lyhyt kuvaus toisesta aiheesta.</p>
                <div class="tpl-card-footer">
                    <a href="kerhokirjeet.php" class="tpl-btn tpl-btn-primary">Lue lisää</a>
                </div>
            </article>

            <article class="tpl-card">
                <h3>Kortti 3</h3>
                <p>Lyhyt kuvaus kolmannesta aiheesta.</p>
                <div class="tpl-card-footer">
                    <a href="ra-kurssit.php" class="tpl-btn tpl-btn-primary">Lue lisää</a>
                </div>
            </article>
        </div>
    </main>

    <?php include 'components/footer.php'; ?>
</body>
</html>

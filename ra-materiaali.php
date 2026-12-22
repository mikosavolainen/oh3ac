<?php
$material_root = __DIR__ . DIRECTORY_SEPARATOR . 'opetusmateriaali';
$material_groups = [];
$material_titles = [
    'K-moduulin_opetusmoniste_Radio_OH3AC_2026' => 'K-moduulin opetusmoniste (2026)',
    'T1-moduulin_opetusmoniste_Radio_OH3AC_2026' => 'T1-moduulin opetusmoniste (2026)',
    'IARU_Region_1_HF_Bandplan' => 'IARU Region 1:n HF-taajuussuunnitelma',
    'Kauppapaikat_ja_ra-ryhmat' => 'Kauppapaikat ja radioamatööriryhmät',
    'Kurssiesite_Radio_OH3AC_2024' => 'Radio OH3AC:n kurssiesite (2024)',
    'OH3AC_Bandijako_2022 (1)' => 'OH3AC:n bandijako (2022)',
    'Opetussuunnitelma_Radio_OH3AC_2024' => 'Radio OH3AC:n opetussuunnitelma (2024)',
    'Taajuusalueet_ja_suurimmat_sallitut_lähetystehot_2022-06-15' => 'Taajuusalueet ja sallitut lähetystehot (2022)',
    'Tutkintojen_vastaanottajat' => 'Radioamatööritutkintojen vastaanottajat',
    'Viestintavirasto_6J_2014M' => 'Radioamatöörimääräykset (Viestintävirasto, 2014)',
];
$search_query = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';

if (is_dir($material_root)) {
    $directory = new RecursiveDirectoryIterator($material_root, FilesystemIterator::SKIP_DOTS);
    $iterator = new RecursiveIteratorIterator($directory, RecursiveIteratorIterator::LEAVES_ONLY);

    foreach ($iterator as $file) {
        if (!$file->isFile() || strtolower($file->getExtension()) !== 'pdf') {
            continue;
        }

        $relative_path = substr($file->getPathname(), strlen($material_root) + 1);
        $relative_url = implode('/', array_map('rawurlencode', explode('/', str_replace('\\', '/', $relative_path))));
        $group_key = dirname(str_replace('\\', '/', $relative_path));
        if ($group_key === '.') {
            $group_key = '';
        }

        $file_key = pathinfo($file->getFilename(), PATHINFO_FILENAME);
        $title = isset($material_titles[$file_key])
            ? $material_titles[$file_key]
            : trim(str_replace(['_', '-'], ' ', $file_key));

        if ($file->getSize() >= 1048576) {
            $size_label = number_format($file->getSize() / 1048576, 1, ',', ' ') . ' Mt';
        } else {
            $size_label = number_format($file->getSize() / 1024, 0, ',', ' ') . ' kt';
        }

        $material_groups[$group_key][] = [
            'title' => $title,
            'search' => $file->getFilename(),
            'url' => 'opetusmateriaali/' . $relative_url,
            'size' => $size_label,
        ];
    }
}

foreach ($material_groups as &$group_files) {
    usort($group_files, function ($first, $second) {
        return strnatcasecmp($first['title'], $second['title']);
    });
}
unset($group_files);

$group_order = ['K', 'T1', 'T2', ''];
uksort($material_groups, function ($first, $second) use ($group_order) {
    $first_order = array_search($first, $group_order, true);
    $second_order = array_search($second, $group_order, true);
    $first_order = $first_order === false ? 99 : $first_order;
    $second_order = $second_order === false ? 99 : $second_order;
    return $first_order === $second_order ? strnatcasecmp($first, $second) : $first_order - $second_order;
});

$group_details = [
    '' => [
        'title' => 'Lisämateriaalit',
        'description' => 'Taajuuksiin, bandijakoihin, kurssiin ja tutkintoon liittyviä täydentäviä aineistoja.',
    ],
    'K' => [
        'title' => 'K-moduuli – määräykset ja radioamatööritoiminta',
        'description' => 'Aloita K-moduulin opetusmonisteesta ja kertaa sen rinnalla täydentäviä aineistoja.',
    ],
    'T1' => [
        'title' => 'T1-moduuli – tekniikan perusteet',
        'description' => 'T1-moduulin opetusmoniste kokoaa perustutkinnon teknisiä aiheita.',
    ],
    'T2' => [
        'title' => 'T2-moduuli – yleisluokan tekniikka',
        'description' => 'Tähän ryhmään lisätyt aineistot tulevat näkyviin automaattisesti.',
    ],
];

function ra_material_contains($text, $query) {
    if (function_exists('mb_stripos')) {
        return mb_stripos($text, $query, 0, 'UTF-8') !== false;
    }
    return stripos($text, $query) !== false;
}

function ra_material_escape($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$visible_count = 0;
$total_count = 0;
foreach ($material_groups as $group_files) {
    foreach ($group_files as $material) {
        $total_count++;
        if ($search_query === '' || ra_material_contains($material['title'] . ' ' . $material['search'], $search_query)) {
            $visible_count++;
        }
    }
}
?>
<!doctype html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Radio OH3AC:n radioamatööritutkintojen opetusmonisteet ja täydentävät opiskelumateriaalit.">
    <title>Radioamatöörin opiskelumateriaalit – OH3AC</title>
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="icon" type="image/x-icon" href="./images/Logot/oh3ac5.ico">
</head>
<body class="ra-material-page">
    <a class="ra-material-skip-link" href="#ra-material-main">Siirry opiskelumateriaaleihin</a>
    <?php include 'components/header.php'; ?>

    <main class="ra-material-main" id="ra-material-main">
        <section class="ra-material-hero" aria-labelledby="ra-material-title">
            <p class="ra-material-eyebrow">Radio OH3AC · opetusmateriaalit</p>
            <h1 id="ra-material-title">Opiskele radioamatööriksi</h1>
            <p class="ra-material-lead">Löydät tältä sivulta K- ja T1-moduulien opetusmonisteet sekä radioamatööriopiskelua tukevat aineistot.</p>
            <a class="ra-material-primary-link" href="#ra-material-list">Siirry materiaaleihin <span aria-hidden="true">↓</span></a>
        </section>

        <section class="ra-material-study" aria-labelledby="ra-study-title">
            <div class="ra-material-section-heading">
                <p class="ra-material-eyebrow">Näin pääset alkuun</p>
                <h2 id="ra-study-title">Etene omaan tahtiisi</h2>
            </div>
            <ol class="ra-study-steps">
                <li class="ra-study-step">
                    <span class="ra-study-number" aria-hidden="true">1</span>
                    <div>
                        <h3>Aloita K-moduulista</h3>
                        <p>Tutustu K-moduulin opetusmonisteeseen ja merkitse muistiin kysymykset, joihin haluat palata.</p>
                    </div>
                </li>
                <li class="ra-study-step">
                    <span class="ra-study-number" aria-hidden="true">2</span>
                    <div>
                        <h3>Opiskele tekniikan perusteet</h3>
                        <p>Jatka T1-moduulin monisteeseen ja kertaa aiheita täydentävien aineistojen avulla.</p>
                    </div>
                </li>
                <li class="ra-study-step">
                    <span class="ra-study-number" aria-hidden="true">3</span>
                    <div>
                        <h3>Kertaa ja harjoittele</h3>
                        <p>Tutustu taajuus- ja bandijakotaulukoihin ja kokeile harjoituskysymyksiä.</p>
                    </div>
                </li>
            </ol>
        </section>

        <section class="ra-materials-section" id="ra-material-list" aria-labelledby="ra-materials-title">
            <div class="ra-material-section-heading">
                <p class="ra-material-eyebrow">PDF-aineistot</p>
                <h2 id="ra-materials-title">Opiskelumateriaalit</h2>
                <p>Valitse aineisto avataksesi PDF-tiedoston. Tiedostokoko näkyy linkin yhteydessä.</p>
            </div>

            <form class="ra-material-search" action="ra-materiaali.php#ra-material-list" method="get" role="search">
                <label for="ra-material-query">Hae materiaaleista</label>
                <div class="ra-material-search-controls">
                    <input id="ra-material-query" name="q" type="search" value="<?php echo ra_material_escape($search_query); ?>" placeholder="Esim. K-moduuli tai taajuus">
                    <button type="submit">Hae</button>
                    <?php if ($search_query !== ''): ?>
                        <a class="ra-material-reset" href="ra-materiaali.php#ra-material-list">Tyhjennä haku</a>
                    <?php endif; ?>
                </div>
            </form>

            <p class="ra-material-result-count" role="status" aria-live="polite">
                <?php echo (int) $visible_count; ?> <?php echo $visible_count === 1 ? 'aineisto' : 'aineistoa'; ?>
                <?php if ($search_query !== ''): ?>haulla “<?php echo ra_material_escape($search_query); ?>”<?php endif; ?>
            </p>

            <?php if ($total_count === 0): ?>
                <p class="ra-material-empty" role="status">Materiaaleja ei löytynyt. Tarkista, että PDF-tiedostot ovat opetusmateriaali-kansiossa.</p>
            <?php elseif ($visible_count === 0): ?>
                <p class="ra-material-empty" role="status">Haulla ei löytynyt aineistoja. Kokeile toista hakusanaa.</p>
            <?php else: ?>
                <?php foreach ($material_groups as $group_key => $group_files): ?>
                    <?php
                    $group_info = isset($group_details[$group_key])
                        ? $group_details[$group_key]
                        : ['title' => ucfirst(str_replace(['_', '-'], ' ', $group_key)), 'description' => 'Tähän kansioon tallennetut opiskeluaineistot.'];
                    $visible_files = [];
                    foreach ($group_files as $material) {
                        if ($search_query === '' || ra_material_contains($material['title'] . ' ' . $material['search'], $search_query)) {
                            $visible_files[] = $material;
                        }
                    }
                    if (count($visible_files) === 0) {
                        continue;
                    }
                    ?>
                    <section class="ra-material-group" aria-labelledby="ra-group-<?php echo ra_material_escape($group_key === '' ? 'extra' : preg_replace('/[^a-zA-Z0-9_-]/', '-', $group_key)); ?>">
                        <div class="ra-material-group-heading">
                            <div>
                                <h3 id="ra-group-<?php echo ra_material_escape($group_key === '' ? 'extra' : preg_replace('/[^a-zA-Z0-9_-]/', '-', $group_key)); ?>"><?php echo ra_material_escape($group_info['title']); ?></h3>
                                <p><?php echo ra_material_escape($group_info['description']); ?></p>
                            </div>
                            <span class="ra-material-group-count"><?php echo count($visible_files); ?> kpl</span>
                        </div>
                        <ul class="ra-material-grid">
                            <?php foreach ($visible_files as $material): ?>
                                <li>
                                    <article class="ra-material-card">
                                        <span class="ra-material-file-type" aria-hidden="true">PDF</span>
                                        <h4><a href="<?php echo ra_material_escape($material['url']); ?>"><?php echo ra_material_escape($material['title']); ?></a></h4>
                                        <p class="ra-material-file-meta">PDF-dokumentti <span aria-hidden="true">·</span> <?php echo ra_material_escape($material['size']); ?></p>
                                    </article>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </section>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

        <section class="ra-material-links" aria-labelledby="ra-more-title">
            <div class="ra-material-section-heading">
                <p class="ra-material-eyebrow">Lisää harjoiteltavaa</p>
                <h2 id="ra-more-title">Hyödyllisiä verkkosivuja</h2>
            </div>
            <ul class="ra-material-link-list">
                <li><a href="https://www.sral.fi/harrastus/kouluttaudu-radioamatooriksi/" target="_blank" rel="noopener noreferrer">Suomen Radioamatööriliitto: kouluttaudu radioamatööriksi <span aria-hidden="true">↗</span><span class="ra-material-sr-only"> (avautuu uuteen välilehteen)</span></a></li>
                <li><a href="https://www.ar-x.fi/" target="_blank" rel="noopener noreferrer">AR-X: harjoituskokeet <span aria-hidden="true">↗</span><span class="ra-material-sr-only"> (avautuu uuteen välilehteen)</span></a></li>
            </ul>
        </section>
    </main>

    <?php include 'components/footer.php'; ?>
</body>
</html>

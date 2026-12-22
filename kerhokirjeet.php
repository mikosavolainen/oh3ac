<?php
$newsletter_root = __DIR__ . DIRECTORY_SEPARATOR . 'pdf' . DIRECTORY_SEPARATOR . 'Kerhokirjeet';
$newsletter_url_root = 'pdf/' . rawurlencode(basename($newsletter_root));
$newsletter_catalog = [];
$newsletter_folders = glob($newsletter_root . DIRECTORY_SEPARATOR . 'Kerhokirjeet*', GLOB_ONLYDIR);

foreach ($newsletter_folders as $folder_path) {
    $folder_name = basename($folder_path);
    if (!preg_match('/^Kerhokirjeet[ _]+(\d{4})$/', $folder_name, $folder_match)) {
        continue;
    }

    $folder_year = (int) $folder_match[1];
    $pdf_files = glob($folder_path . DIRECTORY_SEPARATOR . '*.pdf');
    foreach ($pdf_files as $pdf_path) {
        $file_name = basename($pdf_path);
        $file_base = pathinfo($file_name, PATHINFO_FILENAME);
        $document_year = $folder_year;
        if (preg_match('/(20\d{2})/', $file_base, $year_match)) {
            $document_year = (int) $year_match[1];
        }

        $issue_number = 0;
        if (preg_match('/(?:^|[^0-9])' . preg_quote((string) $document_year, '/') . '[-_ ]+(\d+)(?!\d)/', $file_base, $issue_match)) {
            $issue_number = (int) $issue_match[1];
        }

        $title = str_replace('_', ' ', $file_base);
        $title = preg_replace('/^OH3AC\s+Kerhokirje\s+/i', 'Kerhokirje ', $title);
        $title = preg_replace('/\s+/', ' ', trim($title));

        $newsletter_catalog[$document_year][] = [
            'title' => $title,
            'file_name' => $file_name,
            'issue' => $issue_number,
            'url' => $newsletter_url_root . '/' . rawurlencode($folder_name) . '/' . rawurlencode($file_name),
        ];
    }
}

krsort($newsletter_catalog, SORT_NUMERIC);
foreach ($newsletter_catalog as &$year_newsletters) {
    usort($year_newsletters, function ($left, $right) {
        if ($left['issue'] === $right['issue']) {
            return strnatcasecmp($left['title'], $right['title']);
        }
        return $right['issue'] - $left['issue'];
    });

    $title_counts = [];
    foreach ($year_newsletters as $newsletter) {
        if (!isset($title_counts[$newsletter['title']])) {
            $title_counts[$newsletter['title']] = 0;
        }
        $title_counts[$newsletter['title']]++;
    }

    foreach ($year_newsletters as &$newsletter) {
        $newsletter['show_file_name'] = $title_counts[$newsletter['title']] > 1;
    }
    unset($newsletter);
}
unset($year_newsletters);

$years = array_keys($newsletter_catalog);
$selected_year = $years ? $years[0] : null;
if (isset($_GET['year'])) {
    $requested_year = (int) $_GET['year'];
    if (isset($newsletter_catalog[$requested_year])) {
        $selected_year = $requested_year;
    }
}
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kerhokirjeet - OH3AC</title>
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="icon" type="image/x-icon" href="./images/Logot/oh3ac5.ico">
</head>
<body>
    <?php include 'components/header.php'; ?>

    <main class="kerhokirjeet-page content-container">
        <h1>Kerhokirjeet</h1>
        <p class="kerhokirjeet-intro">Valitse vuosi ja kerhokirje. Kirje avautuu luettavaksi suoraan tällä sivulla.</p>

        <?php if ($selected_year !== null): ?>
            <form class="newsletter-year-picker" method="get" action="kerhokirjeet.php">
                <label for="newsletter-year">Julkaisuvuosi</label>
                <select id="newsletter-year" name="year" onchange="this.form.submit()">
                    <?php foreach ($years as $year): ?>
                        <option value="<?php echo (int) $year; ?>" <?php echo (int) $year === (int) $selected_year ? 'selected' : ''; ?>><?php echo (int) $year; ?> (<?php echo count($newsletter_catalog[$year]); ?> kirjettä)</option>
                    <?php endforeach; ?>
                </select>
                <noscript><button type="submit">Vaihda vuosi</button></noscript>
            </form>

            <div class="newsletter-layout">
                <section class="newsletter-archive" aria-labelledby="newsletter-list-title">
                    <h2 id="newsletter-list-title">Vuoden <?php echo (int) $selected_year; ?> kerhokirjeet</h2>
                    <div class="newsletter-list-scroll">
                        <ol class="newsletter-list">
                            <?php foreach ($newsletter_catalog[$selected_year] as $newsletter): ?>
                                <li>
                                    <a class="newsletter-choice" href="<?php echo htmlspecialchars($newsletter['url'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" data-pdf-url="<?php echo htmlspecialchars($newsletter['url'], ENT_QUOTES, 'UTF-8'); ?>" data-pdf-title="<?php echo htmlspecialchars($newsletter['title'], ENT_QUOTES, 'UTF-8'); ?>">
                                        <span class="newsletter-choice-title"><?php echo htmlspecialchars($newsletter['title'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php if ($newsletter['show_file_name']): ?>
                                            <span class="newsletter-choice-file"><?php echo htmlspecialchars($newsletter['file_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php endif; ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </div>
                </section>

            </div>
        <?php else: ?>
            <p class="newsletter-empty">Kerhokirjeiden PDF-tiedostoja ei löytynyt.</p>
        <?php endif; ?>
    </main>

    <div id="newsletter-pdf-overlay" class="newsletter-pdf-overlay" role="dialog" aria-modal="true" aria-labelledby="newsletter-pdf-title" hidden>
        <h2 id="newsletter-pdf-title" class="visually-hidden">Kerhokirjeen PDF-lukija</h2>
        <button id="newsletter-close-viewer" class="newsletter-pdf-close index-MenucloseB" type="button" aria-label="Sulje PDF-lukija">
            <i class="fa fa-close" aria-hidden="true"></i>
        </button>
        <iframe id="newsletter-pdf-viewer" class="newsletter-pdf-viewer" src="about:blank" title="Kerhokirjeen PDF-lukija"></iframe>
    </div>

    <script>
        (function () {
            var choices = document.querySelectorAll('.newsletter-choice');
            var overlay = document.getElementById('newsletter-pdf-overlay');
            var title = document.getElementById('newsletter-pdf-title');
            var viewer = document.getElementById('newsletter-pdf-viewer');
            var closeButton = document.getElementById('newsletter-close-viewer');
            var lastChoice = null;

            function closeViewer() {
                overlay.hidden = true;
                viewer.src = 'about:blank';
                document.body.classList.remove('newsletter-pdf-open');
                choices.forEach(function (choice) {
                    choice.removeAttribute('aria-current');
                    choice.classList.remove('is-selected');
                });
                if (lastChoice) lastChoice.focus();
            }

            choices.forEach(function (choice) {
                choice.addEventListener('click', function (event) {
                    event.preventDefault();
                    choices.forEach(function (otherChoice) {
                        otherChoice.removeAttribute('aria-current');
                        otherChoice.classList.remove('is-selected');
                    });

                    lastChoice = choice;
                    choice.setAttribute('aria-current', 'true');
                    choice.classList.add('is-selected');
                    title.textContent = choice.dataset.pdfTitle;
                    viewer.src = choice.dataset.pdfUrl;
                    overlay.hidden = false;
                    document.body.classList.add('newsletter-pdf-open');
                    closeButton.focus();
                });
            });

            if (closeButton) {
                closeButton.addEventListener('click', closeViewer);
            }

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && !overlay.hidden) closeViewer();
            });
        })();
    </script>
    <?php include 'components/footer.php'; ?>
</body>
</html>

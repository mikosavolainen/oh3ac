<?php
// Fallback for servers running PHP < 8.0.
if (!function_exists('str_contains')) {
    function str_contains($haystack, $needle) {
        return $needle !== '' && strpos($haystack, $needle) !== false;
    }
}

function get_remote_data($url) {
    if (function_exists('curl_init')) {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
            CURLOPT_TIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);
        $response = curl_exec($ch);
        curl_close($ch);
        return $response;
    }

    $context = stream_context_create([
        'http' => ['header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)\r\n"]
    ]);
    return @file_get_contents($url, false, $context);
}

function parse_activity_date($value) {
    $value = trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $value));
    if ($value === '') {
        return false;
    }

    if (preg_match('/(\d{4}[-\/.]\d{1,2}[-\/.]\d{1,2}|\d{1,2}[.\/-]\d{1,2}[.\/-]\d{2,4})/', $value, $match)) {
        $value = $match[1];
    }

    $formats = ['!j.n.Y', '!j.n.y', '!j/n/Y', '!j-n-Y', '!Y-m-d', '!Y/m/d'];

    foreach ($formats as $format) {
        $date = DateTime::createFromFormat($format, $value);
        $errors = DateTime::getLastErrors();
        if ($date && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))) {
            return $date;
        }
    }

    return false;
}

function normalize_callsign($value) {
    $callsign = strtoupper(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $value)));
    if ($callsign === '' || str_contains($callsign, 'KUTSUA') || preg_match('/\s/', $callsign) || ctype_digit($callsign)) {
        return false;
    }

    return preg_match('/^(?=.*\d)[A-Z0-9]{2,7}(\/[A-Z0-9]{1,4})?$/', $callsign) ? $callsign : false;
}

$csv_url = 'https://docs.google.com/spreadsheets/d/e/2PACX-1vRMBn5kVHcJTAEkekibCqg1ibVqU-IbkydBTyOLlJs69OjmY4CjMd43UB5mgLaz24gX3oFOlB47Pe2h/pub?gid=0&single=true&output=csv';
$participants = [];
$latest_activity_date = false;
$latest_activity_participants = [];
$sessions_by_date = [];
$csv_data = get_remote_data($csv_url);

if ($csv_data !== false && trim($csv_data) !== '') {
    $csv_handle = fopen('php://temp', 'r+');
    if ($csv_handle !== false) {
        fwrite($csv_handle, $csv_data);
        rewind($csv_handle);

        while (($row = fgetcsv($csv_handle, 0, ',')) !== false) {
            if (!$row || (count($row) === 1 && trim($row[0]) === '')) {
                continue;
            }

            $row_dates = [];
            foreach ($row as $column => $cell) {
                $cell_date = parse_activity_date($cell);
                if ($cell_date) {
                    $row_dates[$column] = $cell_date;
                }
            }

            // The sheet uses date columns, with one participant per cell underneath each date.
            if (count($row_dates) >= 2) {
                $current_column_dates = $row_dates;
                continue;
            }

            foreach ($row as $column => $cell) {
                if (!isset($current_column_dates[$column])) {
                    continue;
                }

                $callsign = normalize_callsign($cell);
                if ($callsign === false) {
                    continue;
                }

                $activity_date = $current_column_dates[$column];
                $date_key = $activity_date->format('Y-m-d');
                if (!isset($sessions_by_date[$date_key])) {
                    $sessions_by_date[$date_key] = [
                        'date' => $activity_date,
                        'participants' => [],
                    ];
                }
                $sessions_by_date[$date_key]['participants'][$callsign] = true;
            }
        }

        fclose($csv_handle);
    }
}

foreach ($sessions_by_date as $session) {
    $session_participants = array_keys($session['participants']);
    if (!$session_participants) {
        continue;
    }

    foreach ($session_participants as $callsign) {
        if (!isset($participants[$callsign])) {
            $participants[$callsign] = 0;
        }
        $participants[$callsign]++;
    }

    if (!$latest_activity_date || $session['date'] > $latest_activity_date) {
        $latest_activity_date = $session['date'];
        $latest_activity_participants = $session_participants;
    }
}

arsort($participants);
$top_participants = array_slice($participants, 0, 10, true);
?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maanantai-illan aktiviteetti - OH3AC</title>
    <link rel="icon" type="image/x-icon" href="./images/Logot/oh3ac5.ico">
    <link rel="stylesheet" href="styles/styles.css">
</head>
<body>
    <?php include 'components/header.php'; ?>

    <main class="aktiviteetti-container content-container">
        <h1>Maanantai-illan aktiviteetti</h1>
        <p>Tervetuloa seuraamaan maanantai-illan 2 m puherinkulan osallistujatilastoja. Rinkula pidetään maanantaisin klo 21 paikallista aikaa Lahden 2 metrin toistimella (OH3RAC).</p>

        <div class="stats-grid">
            <section class="stats-box" aria-labelledby="top-participants-title">
                <h2 id="top-participants-title">Top 10 osallistujat</h2>
                <div class="participant-list-viewport top-participant-list-viewport" role="region" aria-label="Kymmenen eniten osallistunutta" tabindex="0">
                    <table class="participant-list top-participant-list">
                        <thead>
                            <tr>
                                <th class="rank" scope="col">#</th>
                                <th scope="col">Kutsumerkki</th>
                                <th class="count" scope="col">Kertoja</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($top_participants): ?>
                                <?php $rank = 1; foreach ($top_participants as $call => $count): ?>
                                    <tr>
                                        <td class="rank"><?php echo $rank++; ?></td>
                                        <td class="top-participant"><?php echo htmlspecialchars($call, ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td class="count"><?php echo (int) $count; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="participant-empty">Ei osallistujatietoja saatavilla.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="stats-box latest-activity-box" aria-labelledby="latest-activity-title">
                <h2 id="latest-activity-title">Viimeisin aktiviteetti</h2>
                <?php if ($latest_activity_date): ?>
                    <p class="latest-activity-date">
                        <span>Päivämäärä</span>
                        <time datetime="<?php echo htmlspecialchars($latest_activity_date->format('Y-m-d'), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($latest_activity_date->format('j.n.Y'), ENT_QUOTES, 'UTF-8'); ?></time>
                    </p>
                    <p class="latest-activity-count"><?php echo count($latest_activity_participants); ?> osallistujaa</p>
                    <?php if ($latest_activity_participants): ?>
                        <div class="latest-participants-scroll participant-list-viewport" role="region" aria-label="Viimeisimmän aktiviteetin osallistujat" tabindex="0">
                            <table class="participant-list latest-participant-list">
                                <thead>
                                    <tr><th scope="col">Kutsumerkki</th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($latest_activity_participants as $call): ?>
                                        <tr><td class="top-participant"><?php echo htmlspecialchars($call, ENT_QUOTES, 'UTF-8'); ?></td></tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="participant-empty">Tälle päivälle ei löytynyt osallistujamerkintöjä.</p>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="participant-empty">Viimeisimmän aktiviteetin tietoja ei saatu taulukosta.</p>
                <?php endif; ?>
            </section>

            <section class="stats-box all-participants-box" aria-labelledby="all-participants-title">
                <div class="stats-box-heading">
                    <h2 id="all-participants-title">Kaikki osallistujat</h2>
                    <span class="participant-total"><?php echo count($participants); ?> kutsumerkkiä</span>
                </div>
                <label class="participant-search" for="participant-filter">
                    Hae kutsumerkkiä
                    <input id="participant-filter" type="search" placeholder="Esim. OH3ABC" autocomplete="off">
                </label>
                <div class="participant-table-scroll participant-list-viewport" role="region" aria-label="Kaikkien osallistujien taulukko" tabindex="0">
                    <table class="participant-list participant-list-all">
                        <thead>
                            <tr>
                                <th scope="col">Kutsumerkki</th>
                                <th class="count" scope="col">Kertoja</th>
                            </tr>
                        </thead>
                        <tbody id="participants-table-body">
                            <?php if ($participants): ?>
                                <?php foreach ($participants as $call => $count): ?>
                                    <tr data-participant-row>
                                        <td><?php echo htmlspecialchars($call, ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td class="count"><?php echo (int) $count; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="2" class="participant-empty">Ei osallistujatietoja saatavilla.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <p id="participant-no-results" class="participant-empty participant-no-results" hidden>Hakua vastaavaa kutsumerkkiä ei löytynyt.</p>
                </div>
            </section>
        </div>
    </main>

    <script>
        (function () {
            var filter = document.getElementById('participant-filter');
            var rows = document.querySelectorAll('[data-participant-row]');
            var noResults = document.getElementById('participant-no-results');
            if (!filter) return;

            filter.addEventListener('input', function () {
                var query = filter.value.trim().toUpperCase();
                var visibleRows = 0;

                rows.forEach(function (row) {
                    var matches = row.cells[0].textContent.toUpperCase().indexOf(query) !== -1;
                    row.hidden = !matches;
                    if (matches) visibleRows++;
                });

                if (noResults) noResults.hidden = rows.length === 0 || query === '' || visibleRows > 0;
            });
        })();
    </script>
    <?php include 'components/footer.php'; ?>
</body>
</html>

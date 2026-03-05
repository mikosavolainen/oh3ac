<?php include 'components/header.php'; ?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maanantai Aktiviteetti - OH3AC</title>
    <link rel="stylesheet" href="styles/styles.css">
</head>
<body>
    <?php
    // Google Sheets CSV URL - Vaihda tämä oikeaan URL-osoitteeseen
    // Ohje: File -> Share -> Publish to web -> Valitse CSV ja kopioi linkki
    $csv_url = "https://docs.google.com/spreadsheets/d/e/2PACX-1vT5K_L2nS7fO6-Yx4-Xj6L8iU-G6GvS-R4zO6vI9_Y2L0N6S-R4zO6vI9_Y2L0N6S/pub?output=csv";

    // Testidataa siltä varalta ettei URL toimi tai on tyhjä
    $use_test_data = false;
    $participants = [];

    if (!$use_test_data) {
        $context = stream_context_create([
            "http" => [
                "header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/58.0.3029.110 Safari/537.3\r\n"
            ]
        ]);

        // Yritetään hakea data
        $csv_data = @file_get_contents($csv_url, false, $context);

        if ($csv_data !== false) {
            $lines = explode("\n", $csv_data);
            $header = null;
            foreach ($lines as $line) {
                $data = str_getcsv($line);
                if (!$header) {
                    $header = $data;
                    continue;
                }
                if (count($data) >= 2) {
                    // Oletetaan että sarake 1 (indeksi 1) on Kutsumerkki
                    // Voit säätää indeksiä jos tarpeen
                    $callsign = strtoupper(trim($data[1]));
                    if (!empty($callsign)) {
                        if (!isset($participants[$callsign])) {
                            $participants[$callsign] = 0;
                        }
                        $participants[$callsign]++;
                    }
                }
            }
        } else {
            // Jos haku epäonnistuu, voidaan näyttää virhe tai käyttää testidataa
            $use_test_data = true;
        }
    }

    if ($use_test_data) {
        $participants = [
            "OH3ABC" => 12,
            "OH3DEF" => 10,
            "OH3GHI" => 8,
            "OH3JKL" => 5,
            "OH3MNO" => 4,
            "OH3PQR" => 2,
        ];
    }

    // Lajitellaan osallistujat (eniten osallistumisia ensin)
    arsort($participants);

    $top_5 = array_slice($participants, 0, 5, true);
    ?>

    <div class="aktiviteetti-container content-container">
        <h1>Maanantai-illan aktiviteetti</h1>
        <p>Tervetuloa seuraamaan maanantai-illan 2m puherinkuloiden osallistujatilastoja. Rinkula pidetään joka maanantai klo 21:00 paikallista aikaa 2 metrin toistimella.</p>

        <div class="stats-grid">
            <div class="stats-box">
                <h2>Top 5 Osallistujat</h2>
                <table class="participant-list">
                    <thead>
                        <tr>
                            <th class="rank">#</th>
                            <th>Kutsumerkki</th>
                            <th class="count">Lukumäärä</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $rank = 1;
                        foreach ($top_5 as $call => $count): ?>
                        <tr>
                            <td class="rank"><?php echo $rank++; ?></td>
                            <td class="top-participant"><?php echo htmlspecialchars($call); ?></td>
                            <td class="count"><?php echo $count; ?></td>
                        </tr>
                        <?php endforeach;
                        if (empty($top_5)) echo '<tr><td colspan="3" style="text-align:center;">Ei tietoja saatavilla</td></tr>';
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="stats-box">
                <h2>Kaikki osallistujat</h2>
                <div style="max-height: 400px; overflow-y: auto;">
                    <table class="participant-list">
                        <thead>
                            <tr>
                                <th>Kutsumerkki</th>
                                <th class="count">Lukumäärä</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($participants as $call => $count): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($call); ?></td>
                                <td class="count"><?php echo $count; ?></td>
                            </tr>
                            <?php endforeach;
                            if (empty($participants)) echo '<tr><td colspan="2" style="text-align:center;">Ei tietoja saatavilla</td></tr>';
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div style="margin-top: 30px; padding: 15px; background: #eef; border-radius: 8px; font-size: 0.9rem;">
            <h3>Ohje ylläpitoon:</h3>
            <p>Tämä sivu hakee tiedot Google Sheets -taulukosta. Jos haluat päivittää tilastoja:</p>
            <ol>
                <li>Lisää uudet osallistujat Google Sheets -taulukkoon (esim. pvm, kutsu, nimi).</li>
                <li>Varmista, että kutsumerkki on toisessa sarakkeessa (B-sarake).</li>
                <li>Sivu päivittyy automaattisesti kun uutta dataa lisätään taulukkoon.</li>
            </ol>
        </div>
    </div>
    <?php include 'components/footer.php'; ?>
</body>
</html>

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
// Fallback for servers running PHP < 8.0
if (!function_exists('str_contains')) {
    function str_contains($haystack, $needle) {
        return $needle !== '' && strpos($haystack, $needle) !== false;
    }
}

// Function to fetch external remote data (cURL with file_get_contents fallback)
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
        "http" => ["header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)\r\n"]
    ]);
    return @file_get_contents($url, false, $context);
}

include 'components/header.php';
?>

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
    $csv_url = "https://docs.google.com/spreadsheets/d/e/2PACX-1vRMBn5kVHcJTAEkekibCqg1ibVqU-IbkydBTyOLlJs69OjmY4CjMd43UB5mgLaz24gX3oFOlB47Pe2h/pub?gid=0&single=true&output=csv";

    $use_test_data = false;
    $participants = [];

    if (!$use_test_data && !empty($csv_url)) {
        $csv_data = get_remote_data($csv_url);

        if ($csv_data !== false && !empty($csv_data)) {
            $lines = explode("\n", $csv_data);
            
            foreach ($lines as $line) {
                $data = str_getcsv($line);
                
                foreach ($data as $cell) {
                    $callsign = strtoupper(trim($cell));
                    
                    if (!empty($callsign) 
                        && !str_contains($callsign, 'KUTSUA') 
                        && !str_contains($callsign, '202') 
                        && !str_contains($callsign, ' ')
                        && preg_match('/^[A-Z0-9]{2,7}(\/[A-Z0-9]{1,4})?$/', $callsign)) {
                        
                        if (!isset($participants[$callsign])) {
                            $participants[$callsign] = 0;
                        }
                        $participants[$callsign]++;
                    }
                }
            }
        } else {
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
        ];
    }

    arsort($participants);
    $top_5 = array_slice($participants, 0, 10, true);
    ?>

    <div class="aktiviteetti-container content-container">
        <h1>Maanantai-illan aktiviteetti</h1>
        <p>Tervetuloa seuraamaan maanantai-illan 2m puherinkuloiden osallistujatilastoja. Rinkula pidetään joka maanantai klo 21:00 paikallista aikaa lahden 2 metrin toistimella (OH3RAC).</p>

        <div class="stats-grid">
            <div class="stats-box">
                <h2>Top 10 Osallistujat</h2>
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
    </div>
    <?php include 'components/footer.php'; ?>
</body>
</html>

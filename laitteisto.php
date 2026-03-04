<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OH3AC - LAHDEN RADIOAMATÖÖRIKERHO RY</title>
    <link rel="stylesheet" href="styles/styles.css">
</head>
<body>
    <?php include 'components/header.php'; ?>
    <div class="laitteisto content-container">
        <h1>OH3AC Laitteisto</h1>

        <div class="station-hero">
            <img src="images/oh3ac/20250522_110644.jpg" alt="OH3AC Kerhoasema" class="station-img">
            <p>Näkymä kerhoaseman pääpöydältä.</p>
        </div>

        <!-- HF-laitteisto -->
        <section>
            <h2>HF-laitteisto</h2>
            <p>Tässä on listattu HF-alueen laitteet ja antennit.</p>

            <div class="laitteisto-grid">
                <div class="laitteisto-info">
                    <h3>HF-Rigit</h3>
                    <p>Malli: Icom IC-7300</p>
                    <p>Lainattavissa olevat rigit:</p>
                    <ul>
                        <li>Yaesu FT-450</li>
                        <li>icom IC-706</li>
                    </ul>
                    <img src="images/oh3ac/20250522_111036.jpg" alt="Icom IC-7300" class="equipment-img">
                </div>

                <div class="laitteisto-info">
                    <h3>Antennit</h3>
                    <ul>
                        <li>160m puolenaallon dipoli</li>
                        <li>80m puolenaallon dipoli</li>
                        <li>HF-Masto:</li>
                    </ul>
                    <ul>
                        <li>6-elementtinen 15m yagi</li>
                        <li>5-elementtinen 20m yagi</li>
                        <li>2-elementtinen kela-yagi</li>
                        <li>3-elementtinen WARC 12/18m yagi</li>
                        <li>5-elementtinen 10m yagi</li>
                    </ul>
                    <img src="images/oh3ac/hf-masto.jpg" alt="HF-Masto" class="equipment-img">
                </div>

                <div class="laitteisto-info">
                    <h3>Vahvistimet</h3>
                    <ul>
                        <li>ACOM 2000A (1,5 kW, 160-6m)</li>
                        <li>Tokyo Hy-Power HL-700B (600W)</li>
                    </ul>
                    <img src="images/oh3ac/20250522_111103.jpg" alt="Vahvistimet" class="equipment-img">
                </div>
            </div>
        </section>

        <!-- VHF/UHF-laitteisto -->
        <section>
            <h2>VHF/UHF-laitteisto</h2>
            <p>Tässä on listattu VHF/UHF-alueen laitteet ja antennit.</p>

            <div class="laitteisto-grid">
                <div class="laitteisto-info">
                    <h3>VHF/UHF-Rigi</h3>
                    <p>Malli: Icom IC-910</p>
                    <p>Lainattavissa olevat rigit:</p>
                    <ul>
                        <li>Kenwood TM-255E (2m)</li>
                        <li>Kenwood TM-733E (2m&70cm)</li>
                    </ul>
                    <img src="images/oh3ac/20250522_111039.jpg" alt="Icom IC-910" class="equipment-img">
                </div>

                <div class="laitteisto-info">
                    <h3>Antennit</h3>
                    <ul>
                        <li>2m yagi</li>
                        <li>70cm yagi</li>
                    </ul>
                    <img src="images/oh3ac/20250522_110907.jpg" alt="VHF/UHF Antennit" class="equipment-img">
                </div>
            </div>
        </section>

        <section>
            <h2>Kuvia kerhoaseman laitteistosta</h2>
            <div class="equipment-gallery">
                <img src="images/oh3ac/20250522_110644.jpg" alt="Kerhoasema 1">
                <img src="images/oh3ac/20250522_110907.jpg" alt="Kerhoasema 2">
                <img src="images/oh3ac/20250522_111036.jpg" alt="Kerhoasema 3">
                <img src="images/oh3ac/20250522_111039.jpg" alt="Kerhoasema 4">
                <img src="images/oh3ac/20250522_111103.jpg" alt="Kerhoasema 5">
            </div>
        </section>
    </div>
    <?php include 'components/footer.php'; ?>
</body>
</html>
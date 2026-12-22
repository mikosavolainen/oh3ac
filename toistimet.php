<?php
include 'components/header.php';
?>

<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OH3AC - LAHDEN RADIOAMATÖÖRIKERHO RY</title>
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="icon" type="image/x-icon" href="./images/Logot/oh3ac5.ico">
</head>
<body>
    <div class="toistimet content-container">
        <h1>Kerhon Toistinasemat ja DMR</h1>

        <section>
            <h2>Toistinasemat</h2>
            <p>Kerhon kaksi puhetoistinasemaa sijaitsevat Lahden keskustan kupeessa, Radiomäellä, sen itäisessä radiomastossa. Antennien korkeus on n. 200 m asl (above sea level) ja 65 m agl (above ground level). Lokaattori KP20TX. Toistimien kuuluvuusalue kattaa suurimman osan Päijät-Hämettä.</p>
            
            <div class="toistin-info">
                <h3>145.775 MHz (OH3RAC)</h3>
                <ul>
                    <li>Taajuus: 145.775 MHz</li>
                    <li>Erotus: -0,6 MHz</li>
                    <li>Avaussignaali: 1750 Hz</li>
                </ul>
            </div>

            <div class="toistin-info">
                <h3>434.600 MHz (OH3RAC)</h3>
                <ul>
                    <li>Taajuus: 434.600 MHz</li>
                    <li>Erotus: -2,0 MHz</li>
                    <li>Aliääni: 123 Hz</li>
                </ul>
            </div>

            <div class="toistin-info">
                <h3>144.800 MHz APRS-Digipeater (OH3RDH) EI KÄYTÖSSÄ</h3>
                <ul>
                    <li>Taajuus: 144.800 MHz</li>
                    <li>Tyyppi: APRS-Digipeater</li>
                </ul>
            </div>

            <p>Lisätietoja toistimista:</p>
            <ul>
                <li><a href="https://automatic.sral.fi/index.php?st=234" target="_blank">OH3RAC 145.775 MHz</a></li>
                <li><a href="https://automatic.sral.fi/index.php?st=285" target="_blank">OH3RAC 434,600 MHz</a></li>
            </ul>
        </section>

        <section>
            <h2>DMR-Asema</h2>
            <p>Kerholla on DMR-asema. Sen DMR-tunnus on <strong>2443134</strong>.</p>
        </section>

        <section>
            <h2>Yhteystiedot</h2>
            <p>Kerhon toistinasemien valvojana toimii Saku, OH3BKL. Mikäli toistimella kuulee liikennettä, joka ei ole radioamatöörimääräysten mukaista, Sakun tavoittaa puhelinnumerosta <a href="tel:+358453187115">045 318 7115</a>.</p>
        </section>
    </div>
    <?php include 'components/footer.php'; ?>
</body>

</html>
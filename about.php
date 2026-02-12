<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OH3AC - Tietoa kerhosta</title>
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <?php include 'components/header.php'; ?>

    <section class="welcome-hero about-hero">
        <div class="welcome-content">
            <h1>Tietoa OH3AC:sta</h1>
            <p>Lahden Radioamatöörikerho ry - Harrastustoimintaa ja tekniikkaa vuodesta 1930</p>
        </div>
    </section>

    <div class="about-container">
        <section class="about-main-section">
            <div class="about-text-content">
                <h2>Yleistä kerhosta</h2>
                <p>Lahden Radioamatöörikerho ry, OH3AC, on yksi Suomen suurimmista ja aktiivisimmista radioamatöörikerhoista. Kerhomme on perustettu vuonna 1930 ja se on Suomen Radioamatööriliitto ry:n (SRAL) jäsenkerho.</p>

                <p>Toimintamme tarkoituksena on edistää radioamatööriharrastusta, ylläpitää kerhoasemaa ja tarjota jäsenillemme mahdollisuuksia kehittää teknistä osaamistaan ja viestintätaitojaan.</p>

                <h2>Sijainti Radiomäellä</h2>
                <p>Kerhoasema sijaitsee historiallisella ja upealla Radiomäellä Lahden keskustassa, vanhan radioaseman tiloissa. Radiomäki on tunnettu maamerkki kahdesta 150 metriä korkeasta mastostaan, jotka hallitsevat Lahden horisonttia.</p>
                <p>Sijaintimme on ainutlaatuinen, sillä toimimme keskellä elävää radiohistoriaa, mutta käytössämme on moderni tekniikka.</p>
            </div>
            <div class="about-side-image">
                <img src="images/oh3ac/20250522_111036.jpg" alt="Radiomäen mastot" class="responsive-img">
            </div>
        </section>

        <section class="about-features-grid">
            <div class="feature-card">
                <i class="fa fa-graduation-cap"></i>
                <h3>Koulutus</h3>
                <p>Järjestämme säännöllisesti radioamatöörikursseja, jotka antavat valmiudet suorittaa radioamatööritutkinto.</p>
            </div>
            <div class="feature-card">
                <i class="fa fa-rss"></i>
                <h3>Kerhoasema</h3>
                <p>Jäsenten käytössä on huippuluokan radiolaitteisto ja antennit niin HF- kuin VHF/UHF-alueille.</p>
            </div>
            <div class="feature-card">
                <i class="fa fa-trophy"></i>
                <h3>Kilpailut</h3>
                <p>Osallistumme aktiivisesti kotimaisiin ja kansainvälisiin radioamatöörikilpailuihin hyvällä menestyksellä.</p>
            </div>
            <div class="feature-card">
                <i class="fa fa-users"></i>
                <h3>Yhteisö</h3>
                <p>Maanantai-illat ovat kerhon sydän, jolloin kokoontumme vaihtamaan kuulumisia ja harrastamaan yhdessä.</p>
            </div>
        </section>

        <section class="about-cta-section">
            <h2>Tule mukaan toimintaan!</h2>
            <p>Olitpa sitten kokenut konkari tai vasta-alkaja, löydät seurastamme varmasti mielenkiintoista tekemistä ja asiantuntevaa apua.</p>
            <div class="about-buttons">
                <a href="historia.php" class="btn-more">Lue kerhon historiasta</a>
                <a href="jasensivu.php" class="btn-more">Liity jäseneksi</a>
            </div>
        </section>
    </div>

    <?php include 'components/footer.php'; ?>
</body>
</html>

<?php chdir(dirname(__DIR__)); ?>
<!DOCTYPE html>
<html lang="fi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- REPLACE: Poista noindex, nofollow kun siirrät sivun tuotantoon -->
    <meta name="robots" content="noindex, nofollow">
    <!-- REPLACE: Poista <base href="../"> ja <?php chdir(dirname(__DIR__)); ?> kun kopioit tiedoston juureen -->
    <base href="../">

    <!-- REPLACE: Päivitä sivun otsikko, kuvaus, canonical ja Open Graph -tiedot -->
    <title>OH3AC – Wiki / Ohjepohja</title>
    <meta name="description" content="REPLACE: Lyhyt kuvaus asemaohjeesta tai wiki-artikkelista.">
    <link rel="canonical" href="https://www.oh3ac.fi/REPLACE-WIKI.php">
    <meta property="og:title" content="OH3AC – REPLACE: Ohjeen otsikko">
    <meta property="og:description" content="REPLACE: Lyhyt kuvaus ohjeesta.">
    <meta property="og:type" content="article">

    <link rel="icon" type="image/x-icon" href="./images/Logot/oh3ac5.ico">
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="stylesheet" href="styles/templates.css">
</head>
<body>
    <a class="tpl-skip-link" href="#main-content">Siirry pääsisältöön</a>

    <?php include 'components/header.php'; ?>

    <!-- Mobiili / tabletti: ohjevalikon avauspainike -->
    <div class="wiki-mobile-bar">
        <button type="button" class="wiki-drawer-toggle" aria-expanded="false" aria-controls="wiki-sidebar" onclick="openWikiDrawer()">
            <i class="fa fa-bars" aria-hidden="true"></i> Ohjevalikko
        </button>
    </div>

    <div id="wiki-backdrop" class="wiki-backdrop" onclick="closeWikiDrawer()"></div>

    <div class="wiki-shell">
        <!-- Vasen kiinteä sivupalkki -->
        <aside id="wiki-sidebar" class="wiki-sidebar" aria-label="Wiki-navigaatio">
            <div class="wiki-sidebar-header">
                <h2 class="wiki-sidebar-title">Sisällysluettelo</h2>
                <button type="button" class="wiki-drawer-close" aria-label="Sulje ohjevalikko" onclick="closeWikiDrawer()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="wiki-search-wrap">
                <label for="wiki-search" class="tpl-label" style="font-size: 0.85rem;">Suodata ohjeita</label>
                <input id="wiki-search" type="search" class="wiki-search-input" placeholder="Etsi otsikkoa..." oninput="filterWikiNav()">
            </div>

            <nav aria-label="Ohjeen osiot">
                <!-- 1. Aloitus -->
                <div class="wiki-nav-group">
                    <button type="button" class="wiki-group-toggle" aria-expanded="true" aria-controls="wiki-group-aloitus" onclick="toggleWikiGroup(this)">
                        <span>Aloitus</span>
                        <i class="fa fa-chevron-right" aria-hidden="true"></i>
                    </button>
                    <ul id="wiki-group-aloitus" class="wiki-nav-sublist">
                        <li><a class="wiki-nav-link is-active" href="#aseman-yleiskuvaus">Aseman yleiskuvaus</a></li>
                        <li><a class="wiki-nav-link" href="#turvallisuus">Turvallisuus ja ennen käynnistystä</a></li>
                    </ul>
                </div>

                <!-- 2. Radiolaitteet -->
                <div class="wiki-nav-group">
                    <button type="button" class="wiki-group-toggle" aria-expanded="true" aria-controls="wiki-group-laitteet" onclick="toggleWikiGroup(this)">
                        <span>Radiolaitteet</span>
                        <i class="fa fa-chevron-right" aria-hidden="true"></i>
                    </button>
                    <ul id="wiki-group-laitteet" class="wiki-nav-sublist">
                        <li><a class="wiki-nav-link" href="#hf-asema">HF-asema</a></li>
                        <li><a class="wiki-nav-link" href="#vhf-uhf-asema">VHF/UHF-asema</a></li>
                        <li><a class="wiki-nav-link" href="#antennit">Antennit ja kytkimet</a></li>
                    </ul>
                </div>

                <!-- 3. Käyttöohjeet -->
                <div class="wiki-nav-group">
                    <button type="button" class="wiki-group-toggle" aria-expanded="false" aria-controls="wiki-group-kaytto" onclick="toggleWikiGroup(this)">
                        <span>Käyttöohjeet</span>
                        <i class="fa fa-chevron-right" aria-hidden="true"></i>
                    </button>
                    <ul id="wiki-group-kaytto" class="wiki-nav-sublist" hidden>
                        <li><a class="wiki-nav-link" href="#peruskaytto">Peruskäyttö ja äänenvoimakkuus</a></li>
                        <li><a class="wiki-nav-link" href="#digimodet">Digimodet ja tietokone</a></li>
                        <li><a class="wiki-nav-link" href="#satelliitti">Satelliittityöskentely</a></li>
                    </ul>
                </div>

                <!-- 4. Vianetsintä ja UKK -->
                <div class="wiki-nav-group">
                    <button type="button" class="wiki-group-toggle" aria-expanded="false" aria-controls="wiki-group-ukk" onclick="toggleWikiGroup(this)">
                        <span>Vianetsintä ja UKK</span>
                        <i class="fa fa-chevron-right" aria-hidden="true"></i>
                    </button>
                    <ul id="wiki-group-ukk" class="wiki-nav-sublist" hidden>
                        <li><a class="wiki-nav-link" href="#yleisimmat-ongelmat">Yleisimmät ongelmat</a></li>
                        <li><a class="wiki-nav-link" href="#yhteystiedot">Yhteystiedot</a></li>
                    </ul>
                </div>

                <p id="wiki-nav-empty" class="wiki-nav-empty" hidden>Ei hakutuloksia.</p>
            </nav>
        </aside>

        <!-- Pääsisältöalue -->
        <main id="main-content" class="wiki-main">
            <!-- REPLACE: Poista tämä pohjainfopalkki tuotantosivulta -->
            <div class="tpl-banner-notice" role="note">
                <span><i class="fa fa-book" aria-hidden="true"></i> <strong>Pohja:</strong> Wiki / Asemaohje (<code>template-wiki.php</code>) – pelkkä Lorem ipsum -runko</span>
                <a href="templates/index.php"><i class="fa fa-arrow-left" aria-hidden="true"></i> Sivupohjat</a>
            </div>

            <article class="wiki-article">
                <!-- Murupolku ja otsikko -->
                <nav class="tpl-breadcrumb" aria-label="Murupolku">
                    <a href="index.php">Etusivu</a>
                    <span aria-hidden="true">/</span>
                    <a href="templates/template-wiki.php">Wiki</a>
                    <span aria-hidden="true">/</span>
                    <span aria-current="page">[Otsikko]</span>
                </nav>

                <header>
                    <!-- REPLACE: Päivitä pääotsikko ja metatiedot -->
                    <h1 class="tpl-page-title">[Ohjeen otsikko tähän]</h1>
                    <div class="tpl-meta-row">
                        <span><i class="fa fa-calendar" aria-hidden="true"></i> Päivitetty: PP.KK.VVVV</span>
                        <span><i class="fa fa-folder-o" aria-hidden="true"></i> Kategoria: Radiolaitteet</span>
                        <span><i class="fa fa-clock-o" aria-hidden="true"></i> Lukuaika: X min</span>
                    </div>
                </header>

                <!-- Johdanto -->
                <p class="tpl-lead">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut
                    labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.
                </p>

                <!-- Video-opaskortti (16:9) -->
                <section aria-label="Video-opas">
                    <div class="wiki-video-card">
                        <!-- REPLACE: Korvaa tämä placeholder-div YouTube/Vimeo iframe- tai <video>-elementillä -->
                        <div class="wiki-video-frame" role="img" aria-label="Videopaikka 16:9 ohjevideolle">
                            <i class="fa fa-play-circle" aria-hidden="true"></i>
                            <strong>Videon esikatselupaikka (16:9)</strong>
                            <small>REPLACE: Lisää &lt;iframe&gt; tai &lt;video&gt; tähän</small>
                        </div>
                        <div class="wiki-video-caption">
                            <span><strong>Video:</strong> Lorem ipsum dolor sit amet</span>
                            <span>Kesto: 00:00</span>
                        </div>
                    </div>
                </section>

                <!-- 1. Aloitus -->
                <section id="aseman-yleiskuvaus">
                    <h2>Aseman yleiskuvaus</h2>
                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut
                        labore et dolore magna aliqua. Duis aute irure dolor in reprehenderit in voluptate velit esse
                        cillum dolore eu fugiat nulla pariatur.
                    </p>

                    <div class="tpl-callout">
                        <strong><i class="fa fa-info-circle" aria-hidden="true"></i> Huomio / Vinkki</strong>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent libero.
                        Sed cursus ante dapibus diam.
                    </div>
                </section>

                <section id="turvallisuus">
                    <h2>Turvallisuus ja ennen käynnistystä</h2>
                    <div class="tpl-callout tpl-callout-warning">
                        <strong><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> Varoitus / Turvallisuus</strong>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Excepteur sint occaecat cupidatat non
                        proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
                    </div>

                    <h3>Tarkistuslista</h3>
                    <ul>
                        <li>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</li>
                        <li>Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</li>
                        <li>Ut enim ad minim veniam, quis nostrud exercitation ullamco.</li>
                    </ul>
                </section>

                <!-- 2. Radiolaitteet -->
                <section id="hf-asema">
                    <h2>HF-asema</h2>
                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris massa. Vestibulum lacinia arcu
                        eget nulla. Class aptent taciti sociosqu ad litora torquent per conubia nostra.
                    </p>

                    <h3>Vaiheittaiset ohjeet</h3>
                    <ol>
                        <li>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</li>
                        <li>Praesent libero. Sed cursus ante dapibus diam.</li>
                        <li>Sed nisi. Nulla quis sem at nibh elementum imperdiet.</li>
                        <li>Duis sagittis ipsum. Praesent mauris.</li>
                    </ol>

                    <!-- Kuva + kuvateksti -->
                    <figure class="wiki-figure">
                        <!-- REPLACE: Korvaa oikealla <img>-elementillä ja kuvaavalla alt-tekstillä -->
                        <div class="tpl-media-placeholder" role="img" aria-label="Kuvapaikka 16:9 asemakuvalle tai kytkentäkaaviolle">
                            <i class="fa fa-camera" aria-hidden="true"></i>
                            <span>Kuva / Kaavio (16:9)</span>
                            <small>REPLACE: Korvaa &lt;img src="..." alt="..."&gt; -elementillä</small>
                        </div>
                        <figcaption>Kuva 1: Lorem ipsum dolor sit amet, consectetur adipiscing elit.</figcaption>
                    </figure>
                </section>

                <section id="vhf-uhf-asema">
                    <h2>VHF/UHF-asema</h2>
                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce nec tellus sed augue semper
                        porta. Mauris massa. Vestibulum lacinia arcu eget nulla.
                    </p>

                    <div class="tpl-table-wrap">
                        <table class="tpl-table">
                            <thead>
                                <tr>
                                    <th scope="col">Parametri</th>
                                    <th scope="col">Arvo</th>
                                    <th scope="col">Lisätieto</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Parametri A</td>
                                    <td><code class="wiki-inline-code">000.000 MHz</code></td>
                                    <td>Lorem ipsum dolor sit amet</td>
                                </tr>
                                <tr>
                                    <td>Parametri B</td>
                                    <td><code class="wiki-inline-code">EX-00: 1234</code></td>
                                    <td>Consectetur adipiscing elit</td>
                                </tr>
                                <tr>
                                    <td>Parametri C</td>
                                    <td><code class="wiki-inline-code">00 W</code></td>
                                    <td>Sed do eiusmod tempor</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <section id="antennit">
                    <h2>Antennit ja kytkimet</h2>
                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur sodales ligula in libero.
                        Sed dignissim lacinia nunc. Curabitur tortor.
                    </p>

                    <pre class="wiki-code-block" aria-label="Esimerkkiasetukset"><code># REPLACE: Esimerkkiasetukset / komennot
EX-00: 1234
FREQ : 000.000 MHz
MODE : LOREM</code></pre>
                </section>

                <!-- 3. Käyttöohjeet -->
                <section id="peruskaytto">
                    <h2>Peruskäyttö ja äänenvoimakkuus</h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque nibh. Aenean quam.</p>
                </section>

                <section id="digimodet">
                    <h2>Digimodet ja tietokone</h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. In scelerisque sem at dolor.</p>
                </section>

                <section id="satelliitti">
                    <h2>Satelliittityöskentely</h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas mattis. Sed convallis tristique sem.</p>
                </section>

                <!-- 4. Vianetsintä ja UKK -->
                <section id="yleisimmat-ongelmat">
                    <h2>Yleisimmät ongelmat</h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin ut ligula vel nunc egestas porttitor.</p>
                </section>

                <section id="yhteystiedot">
                    <h2>Yhteystiedot</h2>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Morbi lectus risus, iaculis vel, suscipit quis.</p>
                </section>

                <!-- Edellinen / Seuraava -navigaatio -->
                <nav class="wiki-pager" aria-label="Ohjeiden sivutus">
                    <a class="wiki-pager-link" href="#aseman-yleiskuvaus">
                        <small>&larr; Edellinen ohje</small>
                        <strong>Aseman yleiskuvaus</strong>
                    </a>
                    <a class="wiki-pager-link wiki-pager-link--next" href="#turvallisuus">
                        <small>Seuraava ohje &rarr;</small>
                        <strong>Turvallisuus ja ennen käynnistystä</strong>
                    </a>
                </nav>
            </article>
        </main>
    </div>

    <?php include 'components/footer.php'; ?>

    <script>
        function toggleWikiGroup(button) {
            const targetId = button.getAttribute('aria-controls');
            const list = document.getElementById(targetId);
            const expanded = button.getAttribute('aria-expanded') === 'true';
            button.setAttribute('aria-expanded', String(!expanded));
            list.hidden = expanded;
        }

        function openWikiDrawer() {
            const sidebar = document.getElementById('wiki-sidebar');
            const backdrop = document.getElementById('wiki-backdrop');
            const toggle = document.querySelector('.wiki-drawer-toggle');
            sidebar.classList.add('is-open');
            backdrop.classList.add('is-open');
            if (toggle) toggle.setAttribute('aria-expanded', 'true');
            const closeBtn = sidebar.querySelector('.wiki-drawer-close');
            if (closeBtn) closeBtn.focus();
        }

        function closeWikiDrawer() {
            const sidebar = document.getElementById('wiki-sidebar');
            const backdrop = document.getElementById('wiki-backdrop');
            const toggle = document.querySelector('.wiki-drawer-toggle');
            sidebar.classList.remove('is-open');
            backdrop.classList.remove('is-open');
            if (toggle) {
                toggle.setAttribute('aria-expanded', 'false');
            }
        }

        function filterWikiNav() {
            const query = (document.getElementById('wiki-search').value || '').toLowerCase().trim();
            const groups = document.querySelectorAll('.wiki-nav-group');
            let totalVisible = 0;

            groups.forEach(function (group) {
                const button = group.querySelector('.wiki-group-toggle');
                const list = group.querySelector('.wiki-nav-sublist');
                const items = group.querySelectorAll('li');
                let groupVisible = 0;

                items.forEach(function (li) {
                    const text = li.textContent.toLowerCase();
                    const match = !query || text.includes(query);
                    li.hidden = !match;
                    if (match) groupVisible++;
                });

                group.hidden = groupVisible === 0;
                if (query && groupVisible > 0) {
                    button.setAttribute('aria-expanded', 'true');
                    list.hidden = false;
                }
                totalVisible += groupVisible;
            });

            document.getElementById('wiki-nav-empty').hidden = totalVisible !== 0;
        }

        // Sulje mobiilivalikko linkkiä klikatessa tai Esc-näppäimellä
        document.querySelectorAll('.wiki-nav-link').forEach(function (link) {
            link.addEventListener('click', function () {
                document.querySelectorAll('.wiki-nav-link').forEach(function (l) {
                    l.classList.remove('is-active');
                });
                link.classList.add('is-active');
                closeWikiDrawer();
            });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeWikiDrawer();
            }
        });

        // Automaattinen aktiivisen otsikon seuranta selattaessa
        if ('IntersectionObserver' in window) {
            const sections = document.querySelectorAll('.wiki-article section[id]');
            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    const id = entry.target.getAttribute('id');
                    const activeLink = document.querySelector('.wiki-nav-link[href="#' + id + '"]');
                    if (!activeLink) return;
                    document.querySelectorAll('.wiki-nav-link').forEach(function (l) {
                        l.classList.remove('is-active');
                    });
                    activeLink.classList.add('is-active');
                });
            }, { rootMargin: '-20% 0px -65% 0px', threshold: 0 });

            sections.forEach(function (section) {
                observer.observe(section);
            });
        }
    </script>
</body>
</html>

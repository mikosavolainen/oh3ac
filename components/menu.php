<?php
$current_page = basename($_SERVER['PHP_SELF']);
if (!function_exists('is_active')) {
    function is_active($page, $current_page) {
        return $page === $current_page ? 'active-page' : '';
    }
}

$navigation_items = [
    ['type' => 'link', 'href' => 'index.php', 'label' => 'Etusivu'],
    ['type' => 'link', 'href' => 'kerhokirjeet.php', 'label' => 'Kerhokirjeet'],
    ['type' => 'dropdown', 'label' => 'Esittely', 'children' => [
        ['href' => 'about.php', 'label' => 'Tietoa kerhosta'],
        ['href' => 'laitteisto.php', 'label' => 'OH3AC Laitteisto'],
        ['href' => 'toistimet.php', 'label' => 'Toistimet'],
        ['href' => 'aktiviteetti.php', 'label' => 'Maanantai-aktiviteetti'],
        ['href' => 'Hallitus.php', 'label' => 'Hallitus'],
        ['href' => 'historia.php', 'label' => 'Kerhon historia'],
    ]],
    ['type' => 'link', 'href' => 'jasensivu.php', 'label' => 'Jäsensivut'],
    ['type' => 'link', 'href' => 'oh3r.php', 'label' => 'OH3R'],
    ['type' => 'link', 'href' => 'galleria.php', 'label' => 'Valokuvat'],
    ['type' => 'dropdown', 'label' => 'RA-Kurssi', 'children' => [
        ['href' => 'ra-kurssit.php', 'label' => 'Tulevat kurssit'],
        ['href' => 'ra-materiaali.php', 'label' => 'Materiaali'],
    ]],
    ['type' => 'link', 'href' => 'pikasivu.php', 'label' => 'Pikasivu'],
    //['type' => 'link', 'href' => 'kauppa.php', 'label' => 'Myynnissä'],
   // ['type' => 'link', 'href' => 'sdr.php', 'label' => 'Kerhon SDR'],
    ['type' => 'link', 'href' => 'https://wiki.sral.fi/wiki/Etusivu', 'label' => 'Radio WIKI', 'target' => '_blank'],
    ['type' => 'link', 'href' => 'https://vanhat.oh3ac.fi', 'label' => 'Arkisto(Vanha sivusto)', 'target' => '_blank'],
];

function navigation_link_attributes($item, $current_page) {
    $attributes = 'href="' . htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') . '"';
    if (!empty($item['target'])) {
        $attributes .= ' target="' . htmlspecialchars($item['target'], ENT_QUOTES, 'UTF-8') . '" rel="noopener noreferrer"';
    }
    if (isset($item['href']) && basename($item['href']) === $current_page) {
        $attributes .= ' aria-current="page"';
    }
    return $attributes;
}
?>
<!-- Sidenav -->

<nav id="mySidenav" class="menu" aria-label="Mobiilipäänavigaatio" aria-hidden="true" inert>
    <button type="button" class="closebtn" aria-label="Sulje navigointivalikko" onclick="closeNav()"><span aria-hidden="true">&times;</span></button>
    <?php foreach ($navigation_items as $item): ?>
        <?php if ($item['type'] === 'dropdown'): ?>
            <?php $child_pages = array_column($item['children'], 'href'); ?>
            <?php $dropdown_id = 'menu-dropdown-' . trim(strtolower(preg_replace('/[^a-z0-9]+/i', '-', $item['label'])), '-'); ?>
            <button class="dropdown-btn" aria-controls="<?php echo htmlspecialchars($dropdown_id, ENT_QUOTES, 'UTF-8'); ?>" aria-expanded="false" onclick="toggleDropdown(this)"><?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?></button>
            <div id="<?php echo htmlspecialchars($dropdown_id, ENT_QUOTES, 'UTF-8'); ?>" class="dropdown-container" hidden>
                <?php foreach ($item['children'] as $child): ?>
                    <a class="<?php echo is_active(basename($child['href']), $current_page); ?>" <?php echo navigation_link_attributes($child, $current_page); ?>><?php echo htmlspecialchars($child['label'], ENT_QUOTES, 'UTF-8'); ?></a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <a class="<?php echo is_active(basename($item['href']), $current_page); ?>" <?php echo navigation_link_attributes($item, $current_page); ?>><?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?></a>
        <?php endif; ?>
    <?php endforeach; ?>
</nav>

<nav class="desktop-nav" aria-label="Päänavigaatio">
    <ul class="desktop-nav-list">
        <?php foreach ($navigation_items as $item): ?>
            <?php if ($item['type'] === 'dropdown'): ?>
                <?php $child_pages = array_map('basename', array_column($item['children'], 'href')); ?>
                <li class="desktop-nav-item desktop-nav-dropdown">
                    <details>
                        <summary class="desktop-nav-link <?php echo in_array($current_page, $child_pages, true) ? 'active-page' : ''; ?>"><?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?></summary>
                        <ul class="desktop-nav-submenu">
                            <?php foreach ($item['children'] as $child): ?>
                                <li><a class="<?php echo is_active(basename($child['href']), $current_page); ?>" <?php echo navigation_link_attributes($child, $current_page); ?>><?php echo htmlspecialchars($child['label'], ENT_QUOTES, 'UTF-8'); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </details>
                </li>
            <?php else: ?>
                <li class="desktop-nav-item"><a class="desktop-nav-link <?php echo is_active(basename($item['href']), $current_page); ?>" <?php echo navigation_link_attributes($item, $current_page); ?>><?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?></a></li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ul>
</nav>

<script>
function openNav() {
    const menu = document.getElementById("mySidenav");
    const openButton = document.querySelector('.header-reorderB');
    if (!menu) return;
    menu.style.width = "min(85vw, 320px)";
    menu.removeAttribute('inert');
    menu.setAttribute('aria-hidden', 'false');
    if (openButton) openButton.setAttribute('aria-expanded', 'true');
    const closeButton = menu.querySelector('.closebtn');
    if (closeButton) closeButton.focus();
}

function closeNav() {
    const menu = document.getElementById("mySidenav");
    const openButton = document.querySelector('.header-reorderB');
    if (!menu) return;
    menu.style.width = "0";
    menu.setAttribute('aria-hidden', 'true');
    menu.setAttribute('inert', '');
    if (openButton) {
        openButton.setAttribute('aria-expanded', 'false');
        openButton.focus();
    }
}

    function toggleDropdown(button) {
        const container = button.nextElementSibling;
        const isExpanded = button.getAttribute('aria-expanded') === 'true';
        if (isExpanded) {
            container.style.display = "none";
            container.hidden = true;
            button.setAttribute('aria-expanded', 'false');
            button.classList.remove("active");
        } else {
            container.style.display = "block";
            container.hidden = false;
            button.setAttribute('aria-expanded', 'true');
            button.classList.add("active");
        }
    }

    document.addEventListener('keydown', function (event) {
        const menu = document.getElementById('mySidenav');
        if (event.key === 'Escape' && menu && menu.getAttribute('aria-hidden') === 'false') {
            closeNav();
        }
    });
</script>

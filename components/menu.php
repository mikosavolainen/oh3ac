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

<div id="mySidenav" class="menu">
    <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
    <?php foreach ($navigation_items as $item): ?>
        <?php if ($item['type'] === 'dropdown'): ?>
            <?php $child_pages = array_column($item['children'], 'href'); ?>
            <button class="dropdown-btn <?php echo in_array($current_page, array_map('basename', $child_pages), true) ? 'active' : ''; ?>" onclick="toggleDropdown(this)"><?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?></button>
            <div class="dropdown-container" style="<?php echo in_array($current_page, array_map('basename', $child_pages), true) ? 'display:block;' : ''; ?>">
                <?php foreach ($item['children'] as $child): ?>
                    <a class="<?php echo is_active(basename($child['href']), $current_page); ?>" <?php echo navigation_link_attributes($child, $current_page); ?>><?php echo htmlspecialchars($child['label'], ENT_QUOTES, 'UTF-8'); ?></a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <a class="<?php echo is_active(basename($item['href']), $current_page); ?>" <?php echo navigation_link_attributes($item, $current_page); ?>><?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?></a>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

<nav class="desktop-nav" aria-label="Päänavigaatio">
    <ul class="desktop-nav-list">
        <?php foreach ($navigation_items as $item): ?>
            <?php if ($item['type'] === 'dropdown'): ?>
                <?php $child_pages = array_map('basename', array_column($item['children'], 'href')); ?>
                <li class="desktop-nav-item desktop-nav-dropdown">
                    <details <?php echo in_array($current_page, $child_pages, true) ? 'open' : ''; ?>>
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
    document.getElementById("mySidenav").style.width = "250px";
    const reorderB = document.querySelector('.header-reorderB');
    if (reorderB) reorderB.style.display = 'none';
}

function closeNav() {
    document.getElementById("mySidenav").style.width = "0";
    const reorderB = document.querySelector('.header-reorderB');
    if (reorderB) reorderB.style.display = 'flex';
}

    function toggleDropdown(button) {
        const container = button.nextElementSibling;
        if (container.style.display === "block") {
            container.style.display = "none";
            button.classList.remove("active");
        } else {
            container.style.display = "block";
            button.classList.add("active");
        }
    }
</script>

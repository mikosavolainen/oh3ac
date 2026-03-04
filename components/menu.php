<?php
$current_page = basename($_SERVER['PHP_SELF']);
if (!function_exists('is_active')) {
    function is_active($page, $current_page) {
        return $page === $current_page ? 'active-page' : '';
    }
}
?>
<!-- Sidenav -->

<div id="mySidenav" class="menu">
    <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>


    <a href="index.php" class="<?php echo is_active('index.php', $current_page); ?>">Etusivu</a>

   
    <button class="dropdown-btn <?php echo in_array($current_page, ['about.php', 'laitteisto.php', 'toistimet.php', 'aktiviteetti.php', 'Hallitus.php', 'historia.php']) ? 'active' : ''; ?>" onclick="toggleDropdown(this)">Esittely</button>
    <div class="dropdown-container" style="<?php echo in_array($current_page, ['about.php', 'laitteisto.php', 'toistimet.php', 'aktiviteetti.php', 'Hallitus.php', 'historia.php']) ? 'display:block;' : ''; ?>">
        <a href="about.php" class="<?php echo is_active('about.php', $current_page); ?>">Tietoa kerhosta</a>
        <a href="laitteisto.php" class="<?php echo is_active('laitteisto.php', $current_page); ?>">OH3AC Laitteisto</a>
        <a href="toistimet.php" class="<?php echo is_active('toistimet.php', $current_page); ?>">Toistimet</a>
        <a href="aktiviteetti.php" class="<?php echo is_active('aktiviteetti.php', $current_page); ?>">Maanantai-aktiviteetti</a>
        <a href="Hallitus.php" class="<?php echo is_active('Hallitus.php', $current_page); ?>">Hallitus</a>
        <a href="historia.php" class="<?php echo is_active('historia.php', $current_page); ?>">Kerhon historia</a>
    </div>

    <a href="jasensivu.php" class="<?php echo is_active('jasensivu.php', $current_page); ?>">Jäsensivut</a>
    <a href="oh3r.php" class="<?php echo is_active('oh3r.php', $current_page); ?>">OH3R</a>
    <a href="galleria.php" class="<?php echo is_active('galleria.php', $current_page); ?>">Valokuvat</a>

    <button class="dropdown-btn <?php echo in_array($current_page, ['ra-kurssit.php', 'ra-materiaali.php']) ? 'active' : ''; ?>" onclick="toggleDropdown(this)">RA-Kurssi</button>
    <div class="dropdown-container" style="<?php echo in_array($current_page, ['ra-kurssit.php', 'ra-materiaali.php']) ? 'display:block;' : ''; ?>">
        <a href="ra-kurssit.php" class="<?php echo is_active('ra-kurssit.php', $current_page); ?>">Tulevat kurssit</a>
        <a href="ra-materiaali.php" class="<?php echo is_active('ra-materiaali.php', $current_page); ?>">Materiaali</a>
    </div>
    <a href="pikasivu.php" class="<?php echo is_active('pikasivu.php', $current_page); ?>">Pikasivu</a>
    <a href="kauppa.php" class="<?php echo is_active('kauppa.php', $current_page); ?>">Myynnissä</a>
    <a href="sdr.php" class="<?php echo is_active('sdr.php', $current_page); ?>">Kerhon SDR</a>
    <a href="https://wiki.sral.fi/wiki/Etusivu" target="_blank">Radio WIKI</a>
    <a href="https://vanhat.oh3ac.fi">Arkisto</a>
</div>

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
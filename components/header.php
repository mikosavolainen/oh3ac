  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="icon" href="./images/Logot/oh3ac5.ico">
  <!-- Global site tag (gtag.js) - Google Analytics -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-12E7VJ916H"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-12E7VJ916H', { 'send_page_view': true });
  </script>


<header class="header">
    <!-- Vasen: Hamburger-nappi -->
    <button type="button" class="header-reorderB" aria-label="Avaa navigointivalikko" aria-expanded="false" aria-controls="mySidenav" onclick="openNav()">
        <i class="fa fa-reorder" aria-hidden="true"></i>
    </button>

    <!-- Keskitetty logo ja teksti -->
    <div class="header_center-container">
        <div class="header_logo-text-container">
            <p class="header_logo-text">OH3AC</p>
            <p class="header_logo-text2">Lahden Radioamatöörikerho</p>
        </div>
        <img src="./images/Logot/OH3AC-MastoLogo.svg" alt="Logo" class="header_logo">
    </div>

    <!-- Oikea: Placeholder -->
    <div class="header_right-placeholder"></div>
</header>

<?php include 'components/menu.php'; ?>

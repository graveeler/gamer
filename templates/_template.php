<!doctype html>
<html class="no-js" lang="<?= LANGUAGE ?>">

<head>
    <meta charset="<?= CHARSET ?>">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?= $this->e($title) ?></title>
    <meta name="author" content="<?= AUTHOR ?>">
    <meta name="description" content="<?= DESCRIPTION ?>">
    <meta name="keywords" content="gaming, nft, ecommerce, store, games">
    <meta name="robots" content="INDEX,FOLLOW">
    
    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="57x57" href="https://html.vecurosoft.com/roda/demo/assets/img/favicons/apple-icon-57x57.png">
    <link rel="icon" type="image/png" sizes="32x32" href="https://html.vecurosoft.com/roda/demo/assets/img/favicons/favicon-32x32.png">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Unbounded:wght@200..900&display=swap" rel="stylesheet">
    
    <!-- All CSS File -->
    <!-- Bootstrap -->
    <link rel="stylesheet" href="<?= url('cdn/gamer2/download-version/assets/css/bootstrap.min.css') ?>">
    <!-- Fontawesome Icon -->
    <link rel="stylesheet" href="<?= url('cdn/gamer2/download-version/assets/css/fontawesome.min.css') ?>">
    <!-- Magnific Popup -->
    <link rel="stylesheet" href="<?= url('cdn/gamer2/download-version/assets/css/magnific-popup.min.css') ?>">
    <!-- Slick Slider -->
    <link rel="stylesheet" href="<?= url('cdn/gamer2/download-version/assets/css/slick.min.css') ?>">
    <!-- Animation CSS -->
    <link rel="stylesheet" href="<?= url('cdn/gamer2/download-version/assets/css/animate.min.css') ?>">
    <!-- Custom Cursor CSS -->
    <link rel="stylesheet" href="<?= url('cdn/gamer2/download-version/assets/css/custom-cursor.min.css') ?>">
    <!-- Theme Custom CSS -->
    <link rel="stylesheet" href="<?= url('cdn/gamer2/download-version/assets/css/style.css') ?>">

    <!-- Cabeçalhos dinâmicos para uma determinada página -->
    <?= $this->section('css') ?>

</head>

<body id="body" class="vs-page">
    <!--[if lte IE 9]>
        <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
    <![endif]-->
    
    <!-- Preloader -->
    <div class="preloader" id="preloader">
        <button class="vs-btn preloaderCls">Cancel Preloader</button>
        <div class="preloader-inner">
            <img src="<?= url('cdn/gamer2/download-version/assets/img/logo.svg') ?>" alt="logo">
            <span class="loader"></span>
        </div>
    </div>
    
    <!-- Mobile Menu -->
    <?= $this->insert('sections/mobile-menu'); ?>
    
    <!-- Search Box -->
    <?= $this->insert('sections/search-box'); ?>
    
    <!-- Shopping Cart -->
    <?= $this->insert('sections/shopping-cart'); ?>
    
    <!-- Side Panel -->
    <?= $this->insert('sections/side-panel'); ?>
    
    <!-- Header -->
    <?= $this->insert('sections/header'); ?>

    <!-- Main Content -->
    <?= $this->section('main'); ?>

    <!-- Footer -->
    <?= $this->insert('sections/footer'); ?>
    
    <!-- Back to top -->
    <?= $this->insert('fragments/back-to-top'); ?>
    
    <?php if (!empty(WHATSAPP)) : ?>
        <?= $this->insert('fragments/whatsapp-button'); ?>
    <?php endif; ?>

    <!-- All JavaScript Files -->
    <script src="<?= url('cdn/gamer2/download-version/assets/js/vendor/jquery-1.12.4.min.js'); ?>"></script>
    <script src="<?= url('cdn/gamer2/download-version/assets/js/bootstrap.min.js'); ?>"></script>
    <script src="<?= url('cdn/gamer2/download-version/assets/js/slick.min.js'); ?>"></script>
    <script src="<?= url('cdn/gamer2/download-version/assets/js/jquery.magnific-popup.min.js'); ?>"></script>
    <script src="<?= url('cdn/gamer2/download-version/assets/js/isotope.pkgd.min.js'); ?>"></script>
    <script src="<?= url('cdn/gamer2/download-version/assets/js/gsap.min.js'); ?>"></script>
    <script src="<?= url('cdn/gamer2/download-version/assets/js/ScrollTrigger.min.js'); ?>"></script>
    <script src="<?= url('cdn/gamer2/download-version/assets/js/gsap-scroll-to-plugin.js'); ?>"></script>
    <script src="<?= url('cdn/gamer2/download-version/assets/js/SplitText.js'); ?>"></script>
    <script src="<?= url('cdn/gamer2/download-version/assets/js/gsap-text-animation.js'); ?>"></script>
    <script src="<?= url('cdn/gamer2/download-version/assets/js/wow.min.js'); ?>"></script>
    <script src="<?= url('cdn/gamer2/download-version/assets/js/lenis.min.js'); ?>"></script>
    <script src="<?= url('cdn/gamer2/download-version/assets/js/marquee.js'); ?>"></script>
    <script src="<?= url('cdn/gamer2/download-version/assets/js/custom-cursor.js'); ?>"></script>
    <script src="<?= url('cdn/gamer2/download-version/assets/js/main.js'); ?>"></script>

    <!-- Javascript Global -->
    <script src="<?= url('cdn/js/global.js'); ?>"></script>

    <!-- Scripts dinâmicos para página específica -->
    <?= $this->section('js'); ?>

    <!-- Script para remover preloader -->
    <script>
        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            if (preloader) {
                preloader.style.display = 'none';
            }
        });
        
        // Remover preloader após 3 segundos como fallback
        setTimeout(function() {
            const preloader = document.getElementById('preloader');
            if (preloader) {
                preloader.style.display = 'none';
            }
        }, 3000);
        
        // Botão para cancelar preloader
        document.addEventListener('DOMContentLoaded', function() {
            const cancelBtn = document.querySelector('.preloaderCls');
            if (cancelBtn) {
                cancelBtn.addEventListener('click', function() {
                    const preloader = document.getElementById('preloader');
                    if (preloader) {
                        preloader.style.display = 'none';
                    }
                });
            }
        });
    </script>

</body>

</html>
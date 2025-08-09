<!-- Footer Start -->
<footer class="vs-footer vs-footer--style2 vs-footer--fixed wow animate__fadeInUp" data-wow-delay="0.65s">
  <div class="vs-footer__widgets" data-bg-src="https://html.vecurosoft.com/roda/demo/assets/img/bg/footer-bg-2.png">
    <div class="container">
      <div class="row justify-content-center position-relative">
        <div class="col-xl-auto">
          <div class="vs-footer__widget text-center">
            <a href="#body" class="vs-footer__backtotop">
              <i class="fa-solid fa-caret-up"></i>
              Back To Top
            </a>
            <img src="https://html.vecurosoft.com/roda/demo/assets/img/svg/footer-logo-sep.svg" alt="sep" class="vs-footer__sep">
            <div class="vs-footer__logo mb-20">
              <a href="<?= url('/') ?>">
                <img src="https://html.vecurosoft.com/roda/demo/assets/img/logo.svg" alt="<?= SERVER_NAME ?> Logo">
              </a>
              <!-- Mobile Menu Toggle Button -->
              <button class="menu-toggle active" id="menuToggle" aria-label="Toggle Menu">
                <i class="fal fa-bars"></i>
              </button>
            </div>
            <nav class="main-menu main-menu--footer mobile-nav">
              <!-- Navigation Menu -->
              <ul class="menu show" id="menu">
                <li class="menu-item-has-children">
                  <a class="vs-svg-assets" data-svg-assets="<?= url('cdn/gamer2/download-version/assets/img/svg/svg-menu-bottom-line.svg') ?>" href="<?= url('/') ?>">HOME</a>
                </li>
                <li>
                  <a class="vs-svg-assets" data-svg-assets="<?= url('cdn/gamer2/download-version/assets/img/svg/svg-menu-bottom-line.svg') ?>" href="<?= url('/about') ?>">About</a>
                </li>
                <li>
                  <a class="vs-svg-assets" data-svg-assets="<?= url('cdn/gamer2/download-version/assets/img/svg/svg-menu-bottom-line.svg') ?>" href="<?= url('/service') ?>">Service</a>
                </li>
                <li class="menu-item-has-children">
                  <a class="vs-svg-assets" data-svg-assets="<?= url('cdn/gamer2/download-version/assets/img/svg/svg-menu-bottom-line.svg') ?>" href="<?= url('/shop') ?>">Shop</a>
                </li>
                <li class="menu-item-has-children">
                  <a class="vs-svg-assets" data-svg-assets="<?= url('cdn/gamer2/download-version/assets/img/svg/svg-menu-bottom-line.svg') ?>" href="<?= url('/blog') ?>">Blog</a>
                </li>
                <li>
                  <a class="vs-svg-assets" data-svg-assets="<?= url('cdn/gamer2/download-version/assets/img/svg/svg-menu-bottom-line.svg') ?>" href="<?= url('/contact') ?>">Contact</a>
                </li>
              </ul>
            </nav>
          </div>
        </div>
      </div>
      <hr class="vs-footer__divider">
      <div class="row justify-content-between gy-4">
        <div class="col-lg-4 text-center text-lg-start">
          <h3 class="vs-footer__title--sub">About <span>Information</span></h3>
          <div class="vs-footer__info">
            <span>Address :</span> São Paulo - SP, Brasil
          </div>
          <div class="vs-footer__info">
            <span>Phone :</span> <a href="tel:<?= PHONE ?>"><?= PHONE ?></a>
          </div>
          <div class="vs-footer__info">
            <span>Email :</span> <a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a>
          </div>
        </div>
        <div class="col-lg-6">
          <form class="email-subscription__form">
            <input id="email-subscription3" class="email-subscription__input" type="email" placeholder="Your email address" required autocomplete="off">
            <div class="email-subscription__right">
              <button type="submit" class="vs-btn email-subscription__btn">Subscribe</button>
            </div>
          </form>
          <div class="vs-footer__newsletter--bottom d-flex flex-wrap align-items-center justify-content-center justify-content-lg-end">
            <div class="vs-footer__links">
              <a href="<?= url('/terms') ?>">Terms of use</a>
              <a href="<?= url('/privacy') ?>">Policy</a>
            </div>
            <span class="vs-footer__newsletter--divider"></span>
            <div class="vs-footer__social">
              <?php if (!empty(FACEBOOK)) : ?>
              <a href="<?= FACEBOOK ?>"><i class="fab fa-facebook-f"></i></a>
              <?php endif; ?>
              <?php if (!empty(TWITTER)) : ?>
              <a href="<?= TWITTER ?>"><i class="fa-brands fa-x-twitter"></i></a>
              <?php endif; ?>
              <?php if (!empty(INSTAGRAM)) : ?>
              <a href="<?= INSTAGRAM ?>"><i class="fab fa-instagram"></i></a>
              <?php endif; ?>
              <?php if (!empty(YOUTUBE)) : ?>
              <a href="<?= YOUTUBE ?>"><i class="fab fa-youtube"></i></a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="vs-footer__copyright">
    <div class="container">
      Copyright © <span id="currentYear"><?= date('Y') ?></span> <a href="<?= url('/') ?>"><?= SERVER_NAME ?></a>. All rights reserved.
    </div>
  </div>
</footer>
<!-- Footer End -->
<!--==============================
Offcanvas
============================== -->
<div class="sidemenu-wrapper">
  <div class="sidemenu-content">
    <div class="sidemenu-logo sidemenu-item">
      <a href="<?= url('/') ?>"><img src="https://html.vecurosoft.com/roda/demo/assets/img/logo-black.svg" alt="<?= SERVER_NAME ?>" class="logo"></a>
      <button class="closeButton sideMenuCls">X</button>
    </div>
    <hr class="sidemenu-hr sidemenu-item">
    <div class="sidemenu-inner">
      <div class="sidemenu-body">
        <h3 class="sidemenu-title sidemenu-item">We Were Here on Steam</h3>
        <h4 class="sidemenu-subtitle sidemenu-item">CONTACT US</h4>
        <div class="sidemenu-contact">
          <ul>
            <li class="sidemenu-item">
              <a href="tel:<?= PHONE ?>" class="sidemenu-link"><?= PHONE ?></a>
            </li>
            <li class="sidemenu-item">
              <a href="mailto:<?= EMAIL ?>" class="sidemenu-link"><?= EMAIL ?></a>
            </li>
            <li class="sidemenu-item">
              <a href="<?= url('/') ?>">São Paulo - SP<br>Brasil</a>
            </li>
          </ul>
        </div>
        <h4 class="sidemenu-subtitle style2 text-uppercase sidemenu-item">Subscribe</h4>
        <form class="email-subscription__form sidemenu-item">
          <input id="email-subscription2" class="email-subscription__input" type="email" placeholder="Get News & Updates" required="">
          <div class="email-subscription__right">
            <button type="submit" class="vs-btn email-subscription__btn">
              <svg width="21" height="23" viewBox="0 0 21 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M19.4104 13.157L3.26296 22.242C1.6968 23.1219 -0.142003 21.6027 0.473289 19.9355L3.57409 11.5003L0.473289 3.06498C-0.142003 1.39434 1.6968 -0.121493 3.26296 0.75845L19.4104 9.84339C20.7178 10.5756 20.7144 12.4249 19.4104 13.157Z" fill="#A6D719" />
              </svg>
            </button>
          </div>
        </form>
        <p class="sidemenu-text sidemenu-item">Subscribe para receber as últimas notícias e atualizações sobre o mundo dos jogos e NFTs.</p>
      </div>
      <div class="sidemenu-footer">
        <hr class="sidemenu-hr sidemenu-item">
        <div class="footer-social sidemenu-item">
          <span>follow us on :</span>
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
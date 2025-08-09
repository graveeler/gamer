<?php $this->layout('_template', ['title' => $title]) ?>

<?php $this->start('css'); ?>
<!-- CSS específico da página contact -->
<?php $this->end(); ?>

<?php $this->start('main'); ?>

<!-- Breadcrumb -->
<div class="breadcumb-wrapper" data-bg-src="https://html.vecurosoft.com/roda/demo/assets/img/bg/breadcrumb-bg-1-2.jpg">
  <div class="container">
    <div class="breadcumb-content">
      <h1 class="breadcumb-title wow animate__fadeInUp" data-wow-delay="0.35s">Contact us</h1>
      <div class="breadcumb-menu-wrap">
        <ul class="breadcumb-menu wow animate__fadeInUp" data-wow-delay="0.45s">
          <li><a href="<?= url('/'); ?>">Home</a></li>
          <li>Contact us</li>
        </ul>
      </div>
    </div>
  </div>
  <div class="breadcumb-shape">
    <span class="breadcumb-shape__one"></span>
    <span class="breadcumb-shape__two"></span>
    <span class="breadcumb-shape__three"></span>
  </div>
</div>

<!-- Contact -->
<section class="space space-extra-bottom" data-bg-src="https://html.vecurosoft.com/roda/demo/assets/img/contact/ct-bg.png">
  <div class="container">
    <div class="row gx-60 align-items-center">
      <div class="col-lg-5 mb-30">
        <div class="title-style title-style--style2 mb-0">
          <span class="title-style__small wow animate__fadeInUp" data-wow-delay="0.25s">
            contact us
            <svg width="79" height="6" viewBox="0 0 79 6" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M4 0L0 3.2L4 6H38L39.5 3.4L41.5 6H75L78.5 3.2L75 0H41.5L39.5 2.2L38 0H4Z" fill="#A6D719"></path>
            </svg>
          </span>
          <h2 class="title-style__big wow animate__fadeInUp" data-wow-delay="0.35s">
            get in touch
          </h2>
        </div>
        <div class="contact-info mb-20 wow animate__fadeInUp" data-wow-delay="0.45s">
          <span>Address:</span> dains wQ 966 munich Expresswa 70 Germany, TX 7859
        </div>
        <div class="mb-20">
          <div class="address-info wow animate__fadeInUp" data-wow-delay="0.55s">
            <div class="address-info__icon">
              <i class="fa-light fa-phone-volume"></i>
            </div>
            <div class="address-info__content">
              <span>Customer Service :</span>
              <a href="tel:<?= PHONE ?>"><?= PHONE ?>,</a>
              <a href="tel:<?= PHONE ?>"><?= PHONE ?></a>
            </div>
          </div>
          <div class="address-info wow animate__fadeInUp" data-wow-delay="0.65s">
            <div class="address-info__icon">
              <i class="fa-regular fa-envelope"></i>
            </div>
            <div class="address-info__content">
              <span>Contact :</span>
              <a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a>
            </div>
          </div>
        </div>
        <img class="contact-divider" src="https://html.vecurosoft.com/roda/demo/assets/img/contact/dashed.png" alt="roda">
        <div class="social-style wow animate__fadeInUp" data-wow-delay="0.85s">
          <h4 class="social-style__title mb-0">Follow Us :</h4>
          <ul>
            <?php if (!empty(TWITTER)) : ?>
            <li><a href="<?= TWITTER ?>"><i class="fa-brands fa-x-twitter"></i></a></li>
            <?php endif; ?>
            <?php if (!empty(INSTAGRAM)) : ?>
            <li><a href="<?= INSTAGRAM ?>"><i class="fab fa-instagram"></i></a></li>
            <?php endif; ?>
            <?php if (!empty(GITHUB)) : ?>
            <li><a href="<?= GITHUB ?>"><i class="fab fa-linkedin-in"></i></a></li>
            <?php endif; ?>
            <?php if (!empty(FACEBOOK)) : ?>
            <li><a href="<?= FACEBOOK ?>"><i class="fab fa-vimeo-v"></i></a></li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
      <div class="col-lg-7 mb-30">
        <form action="mail.php" method="post" class="form-style2 ajax-contact wow animate__fadeInUp" data-wow-delay="0.95s">
          <div class="row gx-20">
            <!-- First Name -->
            <div class="col-md-6 form-group">
              <input class="form-control" type="text" name="fname" id="fname" placeholder="Your Name *" required>
            </div>
            <!-- Last Name -->
            <div class="col-md-6 form-group">
              <input class="form-control" type="text" name="lname" id="lname" placeholder="Last Name *" required>
            </div>
            <!-- Email Address -->
            <div class="col-md-6 form-group">
              <input class="form-control" type="email" name="email" id="email" placeholder="Email Address *" required>
            </div>
            <!-- Phone Number -->
            <div class="col-md-6 form-group">
              <input class="form-control" type="tel" name="phone" id="phone" placeholder="Phone *" pattern="[0-9]{10}" required>
            </div>
            <!-- Message -->
            <div class="col-12 form-group">
              <textarea class="form-control" name="message" id="message" placeholder="Type Your Message *" rows="5" required></textarea>
            </div>
            <!-- Submit Button -->
            <div class="col-12">
              <button type="submit" class="vs-btn">Submit Now</button>
            </div>
          </div>
          <!-- Form Messages -->
        </form>
        <p class="form-messages mb-0 mt-3"></p>
      </div>
    </div>
  </div>
</section>
<!-- Contact -->

<!-- Map -->
<div>
  <div class="vs-map wow animate__fadeInUp" data-wow-delay="0.25s">
    <!-- Get Map -->
    <div class="mapouter">
      <div class="gmap_canvas">
        <iframe class="gmap_iframe" style="width: 100%; height: 447px; border: 0; overflow: hidden;" src="https://maps.google.com/maps?width=600&height=447&hl=en&q=2880%20Broadway,%20New%20York&t=&z=14&ie=UTF8&iwloc=B&output=embed" allowfullscreen>
        </iframe>
        <a class="gmap_canvas__credit" href="https://embed-googlemap.com">embed google map</a>
      </div>
    </div>
  </div>
</div>

<?php $this->end(); ?>

<?php $this->start('js'); ?>
<!-- JS específico da página contact -->
<?php $this->end(); ?>
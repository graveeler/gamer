<!--==============================
Cart Sidebar
===============================-->
<div class="sideCart-wrapper">
  <div class="cart-sidebar-content">
    <!-- Close Button -->
    <div class="sidemenu-logo cart-animation-item">
      <a href="<?= url('/') ?>"><img src="https://html.vecurosoft.com/roda/demo/assets/img/logo.svg" alt="<?= SERVER_NAME ?>" class="logo"></a>
      <button class="cart-close-button">X</button>
    </div>
    <!-- Shopping Cart Widget -->
    <div class="shopping-cart-widget">
      <div class="shopping-cart-content">
        <div class="cart-items">
          <div class="cart-item cart-animation-item">
            <img class="cart-item__image" src="https://html.vecurosoft.com/roda/demo/assets/img/nft/nft-shop-sidebar-1-1.jpg" alt="Premium Headphones">
            <div class="item-details">
              <h3><a href="<?= url('/shop-nft') ?>">NFT Game</a></h3>
              <div class="item-controls">
                <div class="quantity">
                  <div class="quantity__field quantity-container">
                    <input type="number" class="qty-input" step="1" min="1" max="100" name="quantity" value="01" title="Qty">
                    <div class="quantity__buttons">
                      <button class="quantity-plus qty-btn"><i class="fa-solid fa-angle-up"></i></button>
                      <button class="quantity-minus qty-btn"><i class="fa-solid fa-angle-down"></i></button>
                    </div>
                  </div>
                </div>
                <span class="item-price">× $100.00</span>
              </div>
            </div>
            <button class="remove-item">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 6 6 18" />
                <path d="m6 6 12 12" />
              </svg>
            </button>
          </div>
          <div class="cart-item cart-animation-item">
            <img class="cart-item__image" src="https://html.vecurosoft.com/roda/demo/assets/img/products/side-product-1-2.png" alt="Premium Headphones">
            <div class="item-details">
              <h3><a href="<?= url('/shop-nft') ?>">Game Controller</a></h3>
              <div class="item-controls">
                <div class="quantity">
                  <div class="quantity__field quantity-container">
                    <input type="number" class="qty-input" step="1" min="1" max="100" name="quantity" value="01" title="Qty">
                    <div class="quantity__buttons">
                      <button class="quantity-plus qty-btn"><i class="fa-solid fa-angle-up"></i></button>
                      <button class="quantity-minus qty-btn"><i class="fa-solid fa-angle-down"></i></button>
                    </div>
                  </div>
                </div>
                <span class="item-price">× $100.00</span>
              </div>
            </div>
            <button class="remove-item">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 6 6 18" />
                <path d="m6 6 12 12" />
              </svg>
            </button>
          </div>
          <div class="cart-item cart-animation-item">
            <img class="cart-item__image" src="https://html.vecurosoft.com/roda/demo/assets/img/nft/nft-shop-sidebar-1-2.jpg" alt="Premium Headphones">
            <div class="item-details">
              <h3><a href="<?= url('/shop-nft') ?>">NFT Game Two</a></h3>
              <div class="item-controls">
                <div class="quantity">
                  <div class="quantity__field quantity-container">
                    <input type="number" class="qty-input" step="1" min="1" max="100" name="quantity" value="01" title="Qty">
                    <div class="quantity__buttons">
                      <button class="quantity-plus qty-btn"><i class="fa-solid fa-angle-up"></i></button>
                      <button class="quantity-minus qty-btn"><i class="fa-solid fa-angle-down"></i></button>
                    </div>
                  </div>
                </div>
                <span class="item-price">× $100.00</span>
              </div>
            </div>
            <button class="remove-item">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 6 6 18" />
                <path d="m6 6 12 12" />
              </svg>
            </button>
          </div>
        </div>
        <div class="cart-footer">
          <div class="subtotal cart-animation-item">
            <span>Subtotal:</span>
            <span class="total-amount">$110.00</span>
          </div>
          <div class="cart-actions">
            <a href="<?= url('/cart') ?>" class="vs-btn cart-animation-item">View Cart</a>
            <a href="<?= url('/checkout') ?>" class="vs-btn vs-btn--style3 cart-animation-item">Checkout</a>
          </div>
        </div>
        <!-- Social Media Links -->
        <div class="footer-social social-style">
          <h4 class="social-style__title mb-0 cart-animation-item">Follow Us :</h4>
          <ul class="cart-animation-item">
            <?php if (!empty(TWITTER)) : ?>
            <li><a href="<?= TWITTER ?>"><i class="fa-brands fa-x-twitter"></i></a></li>
            <?php endif; ?>
            <?php if (!empty(INSTAGRAM)) : ?>
            <li><a href="<?= INSTAGRAM ?>"><i class="fab fa-instagram"></i></a></li>
            <?php endif; ?>
            <?php if (!empty('LINKEDIN')) : ?>
            <li><a href="<?= "LINKEDIN" ?>"><i class="fab fa-linkedin-in"></i></a></li>
            <?php endif; ?>
            <?php if (!empty(YOUTUBE)) : ?>
            <li><a href="<?= YOUTUBE ?>"><i class="fab fa-vimeo-v"></i></a></li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
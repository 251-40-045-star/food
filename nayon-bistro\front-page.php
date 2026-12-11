<?php get_header(); ?>
<main>
  <section class="bistro-hero">
    <div class="bistro-wrap hero-split">
      <div>
        <span class="pill"><?php echo esc_html( get_theme_mod( 'bistro_open_hours', 'Open Daily: 11:00 AM — 11:00 PM' ) ); ?></span>
        <h1><?php echo esc_html( get_theme_mod( 'bistro_hero_title', 'Saffron & Ember — Artisan Kitchen' ) ); ?></h1>
        <p>Handcrafted Bangladeshi fusion plates, wood-fired platters, and curated desserts served with warm hospitality.</p>
        <div class="hero-btns">
          <a href="#menu" class="btn-primary">Explore Food Menu</a>
          <a href="#gallery" class="btn-outline">View Gallery</a>
        </div>
      </div>
      <div class="hero-plate">
        <div class="plate-card">
          <span class="plate-tag">Chef's Signature</span>
          <h3>Smoked Kacchi &amp; Saffron Platter</h3>
          <p>Slow-cooked aromatic basmati, saffron glaze, charred kebabs &amp; mint raita.</p>
          <strong>৳ 680</strong>
        </div>
      </div>
    </div>
  </section>

  <section id="categories" class="bistro-sec">
    <div class="bistro-wrap">
      <h2>Food Categories</h2>
      <div class="cat-grid">
        <div class="cat-card"><span>🥗</span><h3>Starters</h3><p>Crispy bites, soups &amp; mezze bowls</p></div>
        <div class="cat-card"><span>🍛</span><h3>Main Course</h3><p>Signature biryanis, grills &amp; curries</p></div>
        <div class="cat-card"><span>🍰</span><h3>Desserts</h3><p>Saffron cheesecake &amp; traditional sweets</p></div>
        <div class="cat-card"><span>🍹</span><h3>Beverages</h3><p>Mint lassi, cold brew &amp; mocktails</p></div>
      </div>
    </div>
  </section>

  <section id="menu" class="bistro-sec alt-band">
    <div class="bistro-wrap">
      <h2>Interactive Food Menu</h2>
      <?php
      if ( shortcode_exists( 'bistro_menu' ) ) {
        echo do_shortcode( '[bistro_menu]' );
      } else {
        echo '<p>Activate the <strong>Nayon Bistro Menu &amp; Gallery</strong> plugin to load dynamic menu items.</p>';
      }
      ?>
    </div>
  </section>

  <section id="gallery" class="bistro-sec">
    <div class="bistro-wrap">
      <h2>Culinary Image Gallery</h2>
      <?php
      if ( shortcode_exists( 'bistro_gallery' ) ) {
        echo do_shortcode( '[bistro_gallery]' );
      } else {
        echo '<p>Activate the companion plugin to display the interactive lightbox gallery.</p>';
      }
      ?>
    </div>
  </section>

  <section id="reserve" class="bistro-sec alt-band">
    <div class="bistro-wrap reserve-box">
      <div>
        <h2>Reserve Your Table</h2>
        <p>Demo reservation form — this preview does not send or store bookings.</p>
      </div>
      <form id="reserveForm" class="reserve-form">
        <input type="text" id="guestName" placeholder="Full Name" required />
        <input type="number" id="guestCount" min="1" max="20" value="2" required />
        <input type="datetime-local" id="guestTime" required />
        <button type="submit" class="btn-primary">Confirm Reservation</button>
        <p id="reserveMsg" class="reserve-msg"></p>
      </form>
    </div>
  </section>
</main>
<?php get_footer(); ?>

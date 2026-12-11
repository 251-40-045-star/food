<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="bistro-header">
  <div class="bistro-wrap nav-row">
    <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
      <span class="brand-badge">🍽️</span>
      <span><?php bloginfo( 'name' ); ?></span>
    </a>
    <button class="bistro-burger" id="bistroBurger" aria-label="Toggle Menu">☰</button>
    <nav class="bistro-nav" id="bistroNav">
      <?php
      if ( has_nav_menu( 'primary' ) ) {
        wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false ) );
      } else {
        echo '<a href="#menu">Menu</a><a href="#categories">Categories</a><a href="#gallery">Gallery</a><a href="#reserve" class="btn-nav">Reserve Table</a>';
      }
      ?>
    </nav>
  </div>
</header>

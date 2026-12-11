<footer class="bistro-footer">
  <div class="bistro-wrap footer-grid">
    <div>
      <h3><?php bloginfo( 'name' ); ?></h3>
      <p><?php echo esc_html( get_theme_mod( 'bistro_open_hours', 'Open Daily: 11:00 AM — 11:00 PM' ) ); ?></p>
    </div>
    <div>
      <p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> • WordPress Theme by Imtiaj Uddin Nayon (DIU MCT)</p>
    </div>
  </div>
</footer>
<div class="lightbox" id="bistroLightbox" aria-hidden="true">
  <button class="lb-close" id="lbClose" aria-label="Close gallery">&times;</button>
  <div class="lb-box">
    <div id="lbTitle" class="lb-title"></div>
    <div id="lbDesc" class="lb-desc"></div>
  </div>
</div>
<?php wp_footer(); ?>
</body>
</html>

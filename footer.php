<?php /** Theme footer. */ ?>
  <footer class="site-footer">
    <div class="container footer-main">
      <a class="footer-brand" href="<?php echo esc_url( bigfoot_section_url( 'top' ) ); ?>" aria-label="Bigfootbds home"><img class="brand-logo" src="<?php echo esc_url( bigfoot_asset('assets/bigfoot-logo.png') ); ?>" alt="" width="72" height="72"></a>
      <div class="footer-about">
        <h2>About Company</h2>
        <p>Hope, BC Canada</p>
        <a href="tel:<?php echo esc_attr( preg_replace( '/[^+0-9]/', '', bigfoot_phone() ) ); ?>">Phone: <?php echo esc_html( bigfoot_phone() ); ?></a>
        <a href="mailto:<?php echo esc_attr( bigfoot_email() ); ?>"><?php echo esc_html( bigfoot_email() ); ?></a>
        <a href="mailto:leanne@bigfootbds.com">leanne@bigfootbds.com</a>
        <a href="https://www.youtube.com/@BigfootBDS" target="_blank" rel="noopener noreferrer">YouTube</a>
      </div>
      <div class="footer-links-wrap">
        <h2>Useful links</h2>
        <nav class="footer-links" aria-label="Useful links">
          <a href="<?php echo esc_url( bigfoot_section_url( 'top' ) ); ?>">Home</a>
          <a href="<?php echo esc_url( bigfoot_section_url( 'services' ) ); ?>">Business Services</a>
          <a href="<?php echo esc_url( bigfoot_section_url( 'experience' ) ); ?>">Our Experience</a>
          <a href="<?php echo esc_url( bigfoot_section_url( 'how-we-work' ) ); ?>">How We Work</a>
          <a href="<?php echo esc_url( bigfoot_section_url( 'indigenous' ) ); ?>">Indigenous Partnerships</a>
          <a href="<?php echo esc_url( bigfoot_section_url( 'partner-with-bigfoot' ) ); ?>">Partner With Bigfoot</a>
          <a href="<?php echo esc_url( bigfoot_section_url( 'videos' ) ); ?>">Videos</a>
          <a href="<?php echo esc_url( bigfoot_section_url( 'faq' ) ); ?>">FAQs</a>
          <a href="<?php echo esc_url( bigfoot_section_url( 'contact' ) ); ?>">Contact</a>
        </nav>
      </div>
    </div>
    <div class="container footer-bottom">
      <p>Copyright © <?php echo esc_html( wp_date( 'Y' ) ); ?> bigfootbds.com</p>
      <p>Developed by <a href="https://ranstechdigital.com/" target="_blank" rel="noopener noreferrer">RansTech Digital</a></p>
      <a href="#top" class="back-to-top">Back to top <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M8 13V3m0 0L4 7m4-4 4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
    </div>
  </footer>

<?php wp_footer(); ?>
</body>
</html>

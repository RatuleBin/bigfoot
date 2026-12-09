<?php
/** Theme header. */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php if ( ! has_site_icon() ) : ?>
    <link rel="icon" href="<?php echo esc_url( bigfoot_asset( 'assets/bigfoot-logo.png' ) ); ?>" type="image/png">
  <?php endif; ?>
  <meta name="theme-color" content="#204c39">
  <?php if ( is_front_page() ) : ?>
    <meta name="description" content="Bigfoot BDS works with contractors, Indigenous partners and industrial businesses across Western Canada on market development, partnerships and project opportunities.">
    <link rel="preload" href="<?php echo esc_url( bigfoot_asset( 'assets/fonts/source-sans-3-latin-wght-normal.woff2' ) ); ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?php echo esc_url( bigfoot_asset( 'assets/fonts/newsreader-latin-wght-normal.woff2' ) ); ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?php echo esc_url( bigfoot_asset( 'assets/media/forest-aerial.jpg' ) ); ?>" as="image" fetchpriority="high">
  <?php endif; ?>
  <script>document.documentElement.classList.add('js');</script>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header" id="top">
  <div class="utility-bar">
    <div class="utility-inner">
      <p>Hope, BC <span>Serving Western Canada</span></p>
      <div class="utility-links">
        <a href="mailto:<?php echo esc_attr( bigfoot_email() ); ?>"><?php echo esc_html( bigfoot_email() ); ?></a>
        <span class="utility-support">Contact for support</span>
        <a href="tel:<?php echo esc_attr( preg_replace( '/[^+0-9]/', '', bigfoot_phone() ) ); ?>"><?php echo esc_html( bigfoot_phone() ); ?></a>
      </div>
    </div>
  </div>
  <div class="nav-shell">
    <div class="nav-inner">
      <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Bigfoot BDS home">
        <img class="brand-logo" src="<?php echo esc_url( bigfoot_asset( 'assets/bigfoot-logo.png' ) ); ?>" alt="" width="72" height="72">
      </a>
      <button class="menu-toggle" type="button" aria-label="Open navigation" aria-controls="primary-nav" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
      <?php
      wp_nav_menu(
        array(
          'theme_location' => 'primary',
          'container'      => false,
          'menu_id'        => 'primary-nav',
          'menu_class'     => 'primary-nav',
          'fallback_cb'    => 'bigfoot_primary_menu_fallback',
          'items_wrap'     => '<nav id="%1$s" class="%2$s" aria-label="' . esc_attr__( 'Main navigation', 'bigfoot-bds' ) . '"><ul class="primary-nav-list">%3$s</ul></nav>',
          'depth'          => 1,
        )
      );
      ?>
      <a class="nav-cta" href="<?php echo esc_url( bigfoot_booking_url() ); ?>" target="_blank" rel="noopener noreferrer">Book a call</a>
    </div>
  </div>
</header>

<?php
/**
 * Theme Header
 *
 * @hooked best_shop_doctype
 */
do_action( 'best_shop_doctype' );
?>

<head itemscope itemtype="https://schema.org/WebSite">
<?php
/**
 * Before wp_head
 *
 * @hooked best_shop_head
 */
do_action( 'best_shop_before_wp_head' );
wp_head();
?>
</head>

<body <?php body_class(); ?> itemscope itemtype="https://schema.org/WebPage">
<?php
wp_body_open();

/**
 * Before Header
 *
 * @hooked best_shop_page_start
 */
do_action( 'best_shop_before_header' );
?>

<header id="masthead" class="vm-site-header">
  <div class="vm-header-container">
    <div class="vm-header-logo">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
        <span class="vm-logo-text">VM <span class="accent">Wholesale</span></span>
      </a>
    </div>
    
    <div class="vm-nav-overlay"></div>
    
    <nav class="vm-header-nav" id="site-navigation">
      <?php
      wp_nav_menu( array(
        'theme_location' => 'primary',
        'menu_class'     => 'vm-nav-menu',
        'container'      => false,
        'fallback_cb'    => 'wp_page_menu',
        'depth'          => 2,
      ) );
      ?>
      <a href="/vm-whole/contact/" class="vm-btn-contact mobile-only">Contact Us</a>
    </nav>
    
    <div class="vm-header-actions">
      <a href="/vm-whole/contact/" class="vm-btn-contact desktop-only">Contact Us</a>
      <button class="vm-menu-toggle" aria-label="Toggle navigation" aria-controls="site-navigation" aria-expanded="false">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
      </button>
    </div>
  </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const toggle = document.querySelector('.vm-menu-toggle');
  const nav = document.querySelector('.vm-header-nav');
  const overlay = document.querySelector('.vm-nav-overlay');
  
  if (toggle && nav) {
    function toggleMenu() {
      const isExpanded = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', !isExpanded);
      toggle.classList.toggle('active');
      nav.classList.toggle('active');
      if (overlay) overlay.classList.toggle('active');
      document.body.classList.toggle('vm-menu-open');
    }
    
    toggle.addEventListener('click', toggleMenu);
    if (overlay) {
      overlay.addEventListener('click', toggleMenu);
    }
    
    const links = nav.querySelectorAll('a');
    links.forEach(link => {
      link.addEventListener('click', function() {
        if (nav.classList.contains('active')) {
          toggleMenu();
        }
      });
    });
  }
});
</script>

<?php
/**
 * Before posts content
 *
 * @hooked best_shop_primary_page_header
 */
do_action( 'best_shop_before_posts_content' );

/* ================= PRELOADER ================= */
if ( best_shop_get_setting( 'preloader_enabled' ) ) :
?>
  <div class="preloader-center">
    <div class="preloader-ring"></div>
    <span><?php echo esc_html__( 'loading...', 'awesome-shop' ); ?></span>
  </div>
<?php endif; ?>

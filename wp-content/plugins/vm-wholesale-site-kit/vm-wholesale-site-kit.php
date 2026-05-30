<?php
/**
 * Plugin Name: VM Wholesale Site Kit
 * Description: Creates the VM Wholesale 5-page catalog site, item listing grid, clearance listing, and contact form. No cart or checkout.
 * Version: 2.0.0
 * Author: OpenAI ChatGPT
 * Text Domain: vm-wholesale-site-kit
 */

if (!defined('ABSPATH')) {
    exit;
}

define('VMW_VERSION', '2.8.1');
define('VMW_PHONE_DISPLAY', '(647) 718-2948');
define('VMW_PHONE_TEL', '+16477182948');
define('VMW_ADDRESS', '6389 Mississauga Rd, Mississauga, ON L5N 1A5, Canada');

add_action('init', 'vmw_register_product_cpt');
add_action('init', 'vmw_register_nav_menus');
add_action('wp_enqueue_scripts', 'vmw_enqueue_assets');
add_action('wp_footer', 'vmw_inline_scripts');
add_action('wp', 'vmw_hide_page_titles');
add_filter('render_block', 'vmw_maybe_hide_post_title_block', 10, 2);
add_shortcode('vm_product_grid', 'vmw_product_grid_shortcode');
add_shortcode('vm_contact_form', 'vmw_contact_form_shortcode');
add_action('add_meta_boxes', 'vmw_add_product_meta_boxes');
add_action('save_post_vm_product', 'vmw_save_product_meta');
add_filter('manage_vm_product_posts_columns', 'vmw_product_columns');
add_action('manage_vm_product_posts_custom_column', 'vmw_product_column_content', 10, 2);

register_activation_hook(__FILE__, 'vmw_activate_site_kit');
register_deactivation_hook(__FILE__, 'vmw_deactivate_site_kit');

function vmw_activate_site_kit() {
    vmw_register_product_cpt();
    vmw_create_required_pages();
    flush_rewrite_rules();
}

/**
 * Dynamically override page content from PHP functions
 * so edits take effect immediately without reactivation.
 */
// add_filter('the_content', 'vmw_dynamic_page_content', 10, 1);

function vmw_dynamic_page_content($content) {
    if (!in_the_loop() || !is_page() || !is_main_query()) {
        return $content;
    }
    $slug = get_post_field('post_name', get_the_ID());
    switch ($slug) {
        case 'home':      return vmw_page_home();
        case 'about':     return vmw_page_about();
        case 'shop':      return vmw_page_shop();
        case 'clearance': return vmw_page_clearance();
        case 'contact':   return vmw_page_contact();
        default:          return $content;
    }
}

/**
 * Force our custom header HTML regardless of FSE database overrides.
 * Uses render_block which fires for every block including core/template-part.
 */
add_filter('render_block', 'vmw_force_custom_header', 10, 2);

function vmw_force_custom_header($block_content, $parsed_block) {
    if (is_array($parsed_block) &&
        isset($parsed_block['blockName']) &&
        $parsed_block['blockName'] === 'core/template-part' &&
        isset($parsed_block['attrs']['slug']) &&
        $parsed_block['attrs']['slug'] === 'header') {
        return vmw_render_header_html();
    }
    return $block_content;
}

function vmw_render_header_html() {
    $home_url = home_url('/');
    $nav_menu = '';
    if (has_nav_menu('primary')) {
        $nav_menu = wp_nav_menu(array(
            'theme_location' => 'primary',
            'menu_class'     => 'vm-nav-links wp-block-navigation__container',
            'container'      => false,
            'fallback_cb'    => false,
            'echo'           => false,
            'depth'          => 2,
        ));
    }
    if (empty($nav_menu)) {
        $nav_menu = vmw_fallback_nav_menu();
    }
    ob_start();
    ?>
    <header class="wp-block-group alignfull vm-site-header has-background" style="position:sticky;top:0px;z-index:1000">
      <div class="vm-header-inner">
        <div class="vm-header-left">
          <a class="vm-logo" href="<?php echo esc_url($home_url); ?>">VM <span>WHOLESALE</span></a>
        </div>
        <button class="vm-mobile-toggle" aria-label="Toggle navigation menu">
          <span></span><span></span><span></span>
        </button>
        <div class="vm-nav-wrapper">
          <?php echo $nav_menu; ?>
          <a href="tel:<?php echo esc_attr(VMW_PHONE_TEL); ?>" class="vm-header-phone">
            <svg class="vm-phone-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
            <span><?php echo esc_html(VMW_PHONE_DISPLAY); ?></span>
          </a>
          <div class="wp-block-buttons">
            <div class="wp-block-button vm-header-cta">
              <a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url('/contact/') ); ?>">Contact Us</a>
            </div>
          </div>
        </div>
      </div>
    </header>
    <div class="vm-overlay"></div>
    <?php
    return ob_get_clean();
}

function vmw_render_footer_html() {
    $home_url = home_url('/');
    ob_start();
    ?>
    <footer class="vm-site-footer">
      <div class="vm-container">
        <div class="vm-footer-grid">
          <!-- Col 1: Brand Info -->
          <div class="vm-footer-brand">
            <a class="vm-logo" href="<?php echo esc_url($home_url); ?>">VM <span>WHOLESALE</span></a>
            <p class="vm-footer-desc">Your trusted source for brand new products at wholesale prices in the GTA.</p>
            <div class="vm-social-links">
              <a href="#" aria-label="Facebook">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
              </a>
              <a href="#" aria-label="Instagram">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
              </a>
            </div>
          </div>
          
          <!-- Col 2: Quick Links -->
          <div class="vm-footer-links">
            <h4>Quick Links</h4>
            <ul>
              <li><a href="<?php echo esc_url($home_url); ?>">Home</a></li>
              <li><a href="<?php echo esc_url(home_url('/about/')); ?>">About</a></li>
              <li><a href="<?php echo esc_url(home_url('/shop/')); ?>">Shop</a></li>
              <li><a href="<?php echo esc_url(home_url('/clearance/')); ?>">Clearance</a></li>
              <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a></li>
            </ul>
          </div>
          
          <!-- Col 3: Categories -->
          <div class="vm-footer-links">
            <h4>Shop Categories</h4>
            <ul>
              <li><a href="<?php echo esc_url(home_url('/shop/')); ?>?category=electronics">Electronics</a></li>
              <li><a href="<?php echo esc_url(home_url('/shop/')); ?>?category=home-items">Home Items</a></li>
              <li><a href="<?php echo esc_url(home_url('/shop/')); ?>?category=appliances">Appliances</a></li>
              <li><a href="<?php echo esc_url(home_url('/clearance/')); ?>">Clearance</a></li>
              <li><a href="<?php echo esc_url(home_url('/shop/')); ?>">All Products</a></li>
            </ul>
          </div>
          
          <!-- Col 4: Customer Service -->
          <div class="vm-footer-links">
            <h4>Customer Service</h4>
            <ul>
              <li><a href="<?php echo esc_url(home_url('/about/#pickup-delivery')); ?>">Pickup &amp; Delivery</a></li>
              <li><a href="<?php echo esc_url(home_url('/about/#how-it-works')); ?>">How It Works</a></li>
              <li><a href="<?php echo esc_url(home_url('/about/#faqs')); ?>">FAQs</a></li>
              <li><a href="<?php echo esc_url(home_url('/about/#return-policy')); ?>">Return Policy</a></li>
              <li><a href="<?php echo esc_url(home_url('/about/#privacy-policy')); ?>">Privacy Policy</a></li>
            </ul>
          </div>
          
          <!-- Col 5: Contact Info -->
          <div class="vm-footer-contact">
            <h4>Contact Us</h4>
            <ul>
              <li>
                <span class="vm-icon">📍</span>
                <span><?php echo esc_html(VMW_ADDRESS); ?></span>
              </li>
              <li>
                <span class="vm-icon">📞</span>
                <a href="tel:<?php echo esc_attr(VMW_PHONE_TEL); ?>"><?php echo esc_html(VMW_PHONE_DISPLAY); ?></a>
              </li>
              <li>
                <span class="vm-icon">✉️</span>
                <a href="mailto:info@vmwholesale.ca">info@vmwholesale.ca</a>
              </li>
            </ul>
          </div>
        </div>
        
        <div class="vm-footer-bottom">
          <p>&copy; 2026 VM Wholesale. All rights reserved.</p>
        </div>
      </div>
    </footer>
    <?php
    return ob_get_clean();
}

function vmw_register_nav_menus() {
    register_nav_menu('primary', __('Primary Menu', 'vm-wholesale-site-kit'));
}

function vmw_fallback_nav_menu() {
    $pages = get_pages(array('sort_column' => 'menu_order,post_title'));
    if (empty($pages)) return '<ul class="vm-nav-links wp-block-navigation__container"></ul>';
    $current_id = get_the_ID();
    $exclude_slugs = array('contact'); // already shown as CTA button
    ob_start();
    ?><ul class="vm-nav-links wp-block-navigation__container"><?php
    foreach ($pages as $p) {
        if (in_array($p->post_name, $exclude_slugs, true)) continue;
        $active = ($current_id && $p->ID === $current_id) ? ' current-menu-item' : '';
        printf(
            '<li class="wp-block-navigation-item%s"><a class="wp-block-navigation-item__content" href="%s">%s</a></li>',
            esc_attr($active),
            esc_url(get_permalink($p->ID)),
            esc_html($p->post_title)
        );
    }
    ?></ul><?php
    return ob_get_clean();
}

function vmw_deactivate_site_kit() {
    flush_rewrite_rules();
}

function vmw_register_product_cpt() {
    $labels = array(
        'name' => 'VM Items',
        'singular_name' => 'VM Item',
        'add_new' => 'Add New Item',
        'add_new_item' => 'Add New VM Item',
        'edit_item' => 'Edit VM Item',
        'new_item' => 'New VM Item',
        'view_item' => 'View VM Item',
        'search_items' => 'Search VM Items',
        'not_found' => 'No VM Items found',
        'menu_name' => 'VM Items',
    );

    register_post_type('vm_product', array(
        'labels' => $labels,
        'public' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-store',
        'supports' => array('title', 'editor', 'excerpt', 'thumbnail'),
        'has_archive' => false,
        'rewrite' => array('slug' => 'item'),
    ));
}

function vmw_enqueue_assets() {
    wp_enqueue_style(
        'vm-wholesale-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'vm-wholesale-site-kit',
        plugin_dir_url(__FILE__) . 'assets/css/vm-wholesale.css',
        array('vm-wholesale-google-fonts'),
        VMW_VERSION
    );
}

/**
 * Automatically fix root-relative links for subdirectory WordPress installations
 */
add_filter('the_content', 'vmw_fix_subdirectory_links', 99);
function vmw_fix_subdirectory_links($content) {
    if (is_admin()) {
        return $content;
    }
    $home_url = home_url();
    $home_path = wp_parse_url($home_url, PHP_URL_PATH);
    if ($home_path && $home_path !== '/') {
        $home_path_clean = trim($home_path, '/');
        // Replace root relative links but NOT those already starting with the home path
        $content = preg_replace(
            '/href=["\']\/(?!' . preg_quote($home_path_clean, '/') . ')([^"\']+)["\']/i',
            'href="' . $home_path . '/$1"',
            $content
        );
    }
    return $content;
}

/**
 * Strip newlines and whitespace between HTML tags before wpautop runs.
 * This prevents WordPress from inserting empty paragraph and break tags in custom layouts.
 */
add_filter('the_content', 'vmw_clean_html_before_wpautop', 9);
function vmw_clean_html_before_wpautop($content) {
    if (is_admin()) {
        return $content;
    }
    // Only run if the content contains our custom VM classes to avoid affecting standard posts
    if (strpos($content, 'vm-') !== false) {
        $content = preg_replace('/>\s+</s', '><', $content);
    }
    return $content;
}

/**
 * Automatically remove empty paragraph tags generated by WordPress wpautop
 */
add_filter('the_content', 'vmw_remove_empty_paragraphs', 99);
function vmw_remove_empty_paragraphs($content) {
    if (is_admin()) {
        return $content;
    }
    // Remove empty paragraph tags
    $content = preg_replace('/<p>\s*<\/p>/i', '', $content);
    $content = preg_replace('/<p>&nbsp;<\/p>/i', '', $content);
    return $content;
}



function vmw_inline_scripts() {
    ?>
    <script>
    (function() {
      // Mobile menu toggle
      var toggle = document.querySelector('.vm-mobile-toggle');
      var navWrapper = document.querySelector('.vm-nav-wrapper');
      var overlay = document.querySelector('.vm-overlay');

      function toggleMenu() {
        if (navWrapper && toggle) {
          navWrapper.classList.toggle('open');
          toggle.classList.toggle('active');
          document.body.style.overflow = navWrapper.classList.contains('open') ? 'hidden' : '';
        }
        if (overlay) {
          overlay.classList.toggle('active');
        }
      }

      if (toggle) {
        toggle.addEventListener('click', toggleMenu);
      }

      if (overlay) {
        overlay.addEventListener('click', toggleMenu);
      }

      // Close menu on link click
      if (navWrapper) {
        navWrapper.querySelectorAll('a').forEach(function(link) {
          link.addEventListener('click', function() {
            if (navWrapper.classList.contains('open')) {
              toggleMenu();
            }
          });
        });
      }

      // Sticky header shadow
      var header = document.querySelector('.vm-site-header');
      if (header) {
        var observer = new IntersectionObserver(function(entries) {
          entries.forEach(function(entry) {
            if (!entry.isIntersecting) {
              header.classList.add('scrolled');
            } else {
              header.classList.remove('scrolled');
            }
          });
        }, { threshold: 0 });
        observer.observe(document.createElement('div'));
        var sentinel = document.createElement('div');
        sentinel.style.position = 'absolute';
        sentinel.style.top = '0';
        sentinel.style.height = '1px';
        sentinel.style.width = '1px';
        document.body.prepend(sentinel);
        observer.observe(sentinel);
      }

      // Scroll fade-in animations
      var fadeEls = document.querySelectorAll('.vm-fade-in, .vm-fade-in-left, .vm-fade-in-right, .vm-stagger');
      if (fadeEls.length) {
        var io = new IntersectionObserver(function(entries) {
          entries.forEach(function(entry) {
            if (entry.isIntersecting) {
              entry.target.classList.add('vm-visible');
              io.unobserve(entry.target);
            }
          });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
        fadeEls.forEach(function(el) { io.observe(el); });
      }
    })();
    </script>
    <?php
}

/**
 * Hide WordPress default page titles by setting a global flag.
 * The CSS and block render filter handle the actual hiding.
 */
function vmw_hide_page_titles() {
    if (is_page()) {
        add_filter('the_title', function($title, $id) {
            if (is_page($id) && in_the_loop()) {
                return '';
            }
            return $title;
        }, 10, 2);
    }
}

/**
 * Suppress the core/post-title block on our custom pages
 * so it doesn't render even if the template includes it.
 */
function vmw_maybe_hide_post_title_block($block_content, $block) {
    if (!is_page()) {
        return $block_content;
    }
    if (isset($block['blockName']) && $block['blockName'] === 'core/post-title') {
        return '';
    }
    return $block_content;
}

function vmw_create_required_pages() {
    $pages = array(
        'home' => array(
            'title' => 'Home',
            'content' => vmw_page_home(),
        ),
        'about' => array(
            'title' => 'About',
            'content' => vmw_page_about(),
        ),
        'shop' => array(
            'title' => 'Shop',
            'content' => vmw_page_shop(),
        ),
        'clearance' => array(
            'title' => 'Clearance',
            'content' => vmw_page_clearance(),
        ),
        'contact' => array(
            'title' => 'Contact',
            'content' => vmw_page_contact(),
        ),
    );

    foreach ($pages as $slug => $page) {
        $existing = get_posts(array(
            'name' => $slug,
            'post_type' => 'page',
            'post_status' => array('publish', 'draft', 'private'),
            'posts_per_page' => 1,
        ));

        if (!empty($existing)) {
            $page_id = $existing[0]->ID;
            wp_update_post(array(
                'ID' => $page_id,
                'post_title' => $page['title'],
                'post_status' => 'publish',
            ));
        } else {
            $page_id = wp_insert_post(array(
                'post_title' => $page['title'],
                'post_name' => $slug,
                'post_content' => $page['content'],
                'post_status' => 'publish',
                'post_type' => 'page',
            ));
        }

        if ($slug === 'home' && !is_wp_error($page_id)) {
            update_option('show_on_front', 'page');
            update_option('page_on_front', $page_id);
        }
    }
}

/* =====================================================
   HOME PAGE
   ===================================================== */
function vmw_page_home() {
    ob_start();
    ?>
    <section class="vm-hero">
      <div class="vm-container vm-hero-grid">
        <div class="vm-fade-in">
          <p class="vm-kicker">VM Wholesale — Mississauga, GTA</p>
          <h1>Brand New Products at Wholesale Prices</h1>
          <p class="vm-lead">Electronics, appliances, home items, and more at better-than-retail pricing across the GTA.</p>
          <div class="vm-actions">
            <a class="vm-button vm-button-primary" href="/shop/">Shop Products</a>
            <a class="vm-button vm-button-secondary" href="/contact/">Contact Us</a>
          </div>
        </div>
        <div class="vm-hero-card vm-fade-in">
          <h2>Why VM Wholesale?</h2>
          <ul class="vm-check-list">
            <li>100% Brand New Products</li>
            <li>Great Prices on Popular Items</li>
            <li>Convenient Pickup in Mississauga</li>
            <li>Delivery Across the GTA</li>
            <li>New Deals Added Every Week</li>
            <li>Friendly, Responsive Service</li>
          </ul>
        </div>
      </div>
    </section>

    <section class="vm-feature-strip">
      <div class="vm-container">
        <div class="vm-feature-grid vm-stagger">
          <div class="vm-feature-item">
            <div class="vm-feature-icon">✓</div>
            <div class="vm-feature-text">Brand New Products<small>100% new, never used</small></div>
          </div>
          <div class="vm-feature-item">
            <div class="vm-feature-icon">$</div>
            <div class="vm-feature-text">Better Than Retail<small>Pricing you'll love</small></div>
          </div>
          <div class="vm-feature-item">
            <div class="vm-feature-icon">🚚</div>
            <div class="vm-feature-text">Pickup OR Delivery<small>GTA-wide service</small></div>
          </div>
          <div class="vm-feature-item">
            <div class="vm-feature-icon">📍</div>
            <div class="vm-feature-text">GTA Service Area<small>Mississauga & beyond</small></div>
          </div>
          <div class="vm-feature-item">
            <div class="vm-feature-icon">⭐</div>
            <div class="vm-feature-text">Weekly Deals<small>Updated regularly</small></div>
          </div>
        </div>
      </div>
    </section>

    <section class="vm-section">
      <div class="vm-container">
        <div class="vm-section-header vm-fade-in" style="text-align:center;margin-bottom:32px">
          <h2>Shop Popular <span class="highlight">Categories</span></h2>
          <p>Browse current listings or contact us for the newest arrivals.</p>
        </div>
        <div class="vm-category-grid">
          <a class="vm-category-card" href="/shop/">
            <span>Electronics</span>
            <small>Tech, gadgets, and accessories</small>
          </a>
          <a class="vm-category-card" href="/shop/">
            <span>Home Items</span>
            <small>Useful everyday finds</small>
          </a>
          <a class="vm-category-card" href="/shop/">
            <span>Appliances</span>
            <small>Kitchen and household items</small>
          </a>
          <a class="vm-category-card" href="/clearance/">
            <span>Clearance</span>
            <small>Limited quantity markdowns</small>
          </a>
        </div>
      </div>
    </section>

    <section class="vm-section vm-soft-bg">
      <div class="vm-container">
        <div class="vm-section-header vm-fade-in">
          <h2>Featured <span class="highlight">Products</span></h2>
          <p>Browse our current selection of brand new items available now.</p>
        </div>
        [vm_product_grid limit="6" clearance="all"]
      </div>
    </section>

    <section class="vm-section vm-why-choose">
      <div class="vm-container">
        <div class="vm-why-grid">
          <div class="vm-why-content vm-fade-in">
            <p class="vm-kicker">Why Choose Us</p>
            <h2>Why Choose <span class="highlight-blue">VM Wholesale</span>?</h2>
            <p class="vm-intro-lead">We make it simple to get brand new products at prices that beat traditional retail. No membership fees, no gimmicks — just great deals.</p>
            
            <div class="vm-why-list">
              <div class="vm-why-item-card">
                <div class="vm-why-icon-wrapper">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="vm-icon-svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
                <div class="vm-why-text-wrapper">
                  <h3>Brand New Inventory</h3>
                  <p>All products are brand new and sourced directly. No refurbished, open box, or used goods.</p>
                </div>
              </div>
              
              <div class="vm-why-item-card">
                <div class="vm-why-icon-wrapper">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="vm-icon-svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
                <div class="vm-why-text-wrapper">
                  <h3>Wholesale Pricing</h3>
                  <p>Enjoy better-than-retail prices on electronics, appliances, home items, and seasonal products.</p>
                </div>
              </div>
              
              <div class="vm-why-item-card">
                <div class="vm-why-icon-wrapper">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="vm-icon-svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l2.414 2.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h4M3 13h10" />
                  </svg>
                </div>
                <div class="vm-why-text-wrapper">
                  <h3>Flexible Pickup &amp; Delivery</h3>
                  <p>Pick up in Mississauga or arrange delivery across the GTA. We make it convenient for you.</p>
                </div>
              </div>
              
              <div class="vm-why-item-card">
                <div class="vm-why-icon-wrapper">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="vm-icon-svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.907c.961 0 1.36 1.24.588 1.81l-3.97 2.883a1 1 0 00-.364 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.971-2.883a1 1 0 00-1.175 0l-3.97 2.883c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.364-1.118l-3.97-2.883c-.77-.57-.37-1.81.588-1.81h4.906a1 1 0 00.95-.69l1.519-4.674z" />
                  </svg>
                </div>
                <div class="vm-why-text-wrapper">
                  <h3>New Products Weekly</h3>
                  <p>We add new items regularly. Check the Shop page and Clearance section for the latest deals.</p>
                </div>
              </div>
            </div>
          </div>
          
          <div class="vm-why-banner-card vm-fade-in">
            <div class="vm-why-banner-pattern"></div>
            <div class="vm-why-banner-content">
              <div>
                <div class="vm-badge-pill">Mississauga Hub</div>
                <h2>Premium Products.<br>Wholesale Prices.</h2>
                <p>Every single item we sell is verified brand new, in its original packaging. Save up to 40% compared to typical retail outlets.</p>
              </div>
              
              <div>
                <div class="vm-why-stats">
                  <div class="vm-stat-box">
                    <span class="vm-stat-num">100%</span>
                    <span class="vm-stat-label">Brand New</span>
                  </div>
                  <div class="vm-stat-box">
                    <span class="vm-stat-num">GTA</span>
                    <span class="vm-stat-label">Delivery</span>
                  </div>
                </div>
                
                <div class="vm-why-cta-info">
                  <div class="vm-info-row">
                    <span class="vm-info-icon">📍</span>
                    <span>6389 Mississauga Rd, Mississauga, ON</span>
                  </div>
                  <div class="vm-info-row">
                    <span class="vm-info-icon">📞</span>
                    <a href="tel:+16477182948" class="vm-info-link">(647) 718-2948</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="vm-section vm-soft-bg">
      <div class="vm-container">
        <div class="vm-section-header vm-fade-in">
          <h2>How It <span class="highlight">Works</span></h2>
          <p>Getting brand new products at wholesale prices is simple.</p>
        </div>
        <div class="vm-steps-content" style="display:grid;grid-template-columns:repeat(3,1fr);gap:24px">
          <div class="vm-info-panel" style="text-align:center">
            <div style="font-size:2rem;font-weight:800;color:var(--vm-red);margin-bottom:8px">01</div>
            <h3 style="font-size:1.1rem;font-weight:700;margin:0 0 8px">Browse</h3>
            <p style="color:var(--vm-text-light);font-size:0.9rem;line-height:1.6;margin:0">Check the Shop and Clearance pages for current inventory and deals.</p>
          </div>
          <div class="vm-info-panel" style="text-align:center">
            <div style="font-size:2rem;font-weight:800;color:var(--vm-red);margin-bottom:8px">02</div>
            <h3 style="font-size:1.1rem;font-weight:700;margin:0 0 8px">Contact</h3>
            <p style="color:var(--vm-text-light);font-size:0.9rem;line-height:1.6;margin:0">Call or message us to confirm availability and current pricing.</p>
          </div>
          <div class="vm-info-panel" style="text-align:center">
            <div style="font-size:2rem;font-weight:800;color:var(--vm-red);margin-bottom:8px">03</div>
            <h3 style="font-size:1.1rem;font-weight:700;margin:0 0 8px">Pickup or Delivery</h3>
            <p style="color:var(--vm-text-light);font-size:0.9rem;line-height:1.6;margin:0">Arrange pickup in Mississauga or delivery across the GTA.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="vm-clearance-banner">
      <div class="vm-container">
        <div class="vm-fade-in">
          <h2>Clearance &amp; Special Deals</h2>
          <p>Limited quantity items at our best prices. Once they're gone, they're gone — don't miss out.</p>
          <div class="vm-actions">
            <a class="vm-button vm-button-red" href="/clearance/">View Clearance</a>
            <a class="vm-button vm-button-secondary" href="tel:+16477182948">Call to Inquire</a>
          </div>
        </div>
      </div>
    </section>

    <section class="vm-section vm-contact-cta">
      <div class="vm-container vm-fade-in">
        <h2>Ready to Get Started?</h2>
        <p>Have a question about a product, pricing, or delivery? We're here to help.</p>
        <div class="vm-actions">
          <a class="vm-button vm-button-blue" href="/contact/">Contact Us</a>
          <a class="vm-button vm-button-outline-blue" href="tel:+16477182948">Call (647) 718-2948</a>
        </div>
      </div>
    </section>
    <?php
    return ob_get_clean();
}

/* =====================================================
   ABOUT PAGE
   ===================================================== */
function vmw_page_about() {
    ob_start();
    ?>
    <section class="vm-hero">
      <div class="vm-container vm-hero-grid">
        <div class="vm-fade-in">
          <p class="vm-kicker">ABOUT US</p>
          <h1>Your trusted source for brand new products at wholesale prices in the GTA.</h1>
          <p class="vm-lead">We connect GTA shoppers with quality products at prices that make sense.</p>
        </div>
        <div class="vm-hero-card vm-fade-in">
          <h2>Why VM Wholesale?</h2>
          <ul class="vm-check-list">
            <li>100% Brand New Products</li>
            <li>Great Prices on Popular Items</li>
            <li>Convenient Pickup in Mississauga</li>
            <li>Delivery Across the GTA</li>
            <li>New Deals Added Every Week</li>
            <li>Friendly, Responsive Service</li>
          </ul>
        </div>
      </div>
    </section>

    <section class="vm-section">
      <div class="vm-container">
        <div class="vm-two-column">
          <div class="vm-fade-in">
            <h2>Who We Are</h2>
            <p style="color:var(--vm-text-light);line-height:1.7;margin-bottom:16px">VM Wholesale is a Mississauga-based dealer specializing in brand new products at competitive prices. We source across electronics, home items, appliances, and seasonal goods — bringing you quality products without the retail markup.</p>
            <p style="color:var(--vm-text-light);line-height:1.7;margin-bottom:16px">Our mission is simple: provide GTA customers with access to brand new merchandise at better-than-retail pricing, backed by friendly local service.</p>
            <p style="color:var(--vm-text-light);line-height:1.7">New inventory arrives regularly. Whether you're looking for the latest electronics, home essentials, or appliances, check our Shop page for current availability.</p>
          </div>
          <div class="vm-info-panel vm-fade-in">
            <h3>What Sets Us Apart</h3>
            <ul class="vm-check-list">
              <li>100% brand new products — never used or refurbished</li>
              <li>Priced below typical retail on popular items</li>
              <li>Convenient pickup in Mississauga</li>
              <li>Delivery available across the GTA</li>
              <li>New deals added every week</li>
              <li>Friendly, responsive local service</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <section class="vm-section vm-soft-bg">
      <div class="vm-container">
        <div class="vm-two-column">
          <div class="vm-fade-in-left" style="order:1">
            <h2>What We Sell</h2>
            <p style="color:var(--vm-text-light);line-height:1.7;margin-bottom:16px">We offer a curated selection of brand new products across multiple categories. Our inventory changes regularly as new deals become available.</p>
            <div class="vm-category-mini-grid">
              <div class="vm-category-mini-card">
                <strong>Electronics</strong>
                <p>Tech, gadgets, and accessories at wholesale prices.</p>
              </div>
              <div class="vm-category-mini-card">
                <strong>Home Items</strong>
                <p>Quality everyday finds for your home.</p>
              </div>
              <div class="vm-category-mini-card">
                <strong>Appliances</strong>
                <p>Kitchen and household appliances.</p>
              </div>
              <div class="vm-category-mini-card">
                <strong>Seasonal</strong>
                <p>Seasonal products and special finds.</p>
              </div>
            </div>
          </div>
          <div class="vm-info-panel vm-fade-in-right" style="order:2">
            <h3>Our Commitment</h3>
            <ul class="vm-check-list">
              <li>All products are brand new and sourced directly</li>
              <li>No refurbished, open box, or used items</li>
              <li>Transparent pricing with no hidden fees</li>
              <li>Friendly and responsive customer service</li>
              <li>New inventory added regularly</li>
              <li>Flexible pickup and delivery options</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <section class="vm-section">
      <div class="vm-container">
        <div class="vm-two-column">
          <div class="vm-fade-in-left" style="order:1">
            <h2>Our Service Area</h2>
            <p style="color:var(--vm-text-light);line-height:1.7;margin-bottom:16px">Based in Mississauga, we proudly serve customers across the Greater Toronto Area. Whether you're in Mississauga, Toronto, Brampton, Oakville, or beyond, we can arrange pickup or delivery to suit your needs.</p>
            <p style="color:var(--vm-text-light);line-height:1.7">Our location at Mississauga Rd makes it easy for local customers to browse and pick up items. Contact us to confirm product availability and arrange the best option for you.</p>
            <a class="vm-button vm-button-blue vm-button-small" href="/contact/" style="margin-top:16px">Get in Touch</a>
          </div>
          <div class="vm-info-panel vm-fade-in-right" style="order:2">
            <h3>Pickup &amp; Delivery</h3>
            <ul class="vm-check-list">
              <li><strong>Pickup:</strong> 6389 Mississauga Rd, Mississauga — available during business hours</li>
              <li><strong>Delivery:</strong> Available across the GTA — contact us for rates and scheduling</li>
              <li><strong>Hours:</strong> Mon–Fri 10AM–6PM, Sat 10AM–4PM</li>
              <li><strong>Contact:</strong> Call (647) 718-2948 or send us a message</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <section class="vm-mission-section">
      <div class="vm-container vm-fade-in">
        <h2>Our Mission</h2>
        <p>To make quality products accessible and affordable for GTA families and businesses — with transparent pricing, honest service, and a focus on value.</p>
      </div>
    </section>

    <section class="vm-section vm-contact-cta">
      <div class="vm-container vm-fade-in">
        <h2>Have Questions?</h2>
        <p>We're happy to help with product questions, pricing, or delivery arrangements.</p>
        <div class="vm-actions">
          <a class="vm-button vm-button-blue" href="/contact/">Contact Us</a>
          <a class="vm-button vm-button-outline-blue" href="tel:+16477182948">Call (647) 718-2948</a>
        </div>
      </div>
    </section>      </div>
      </div>
    </section>
    <?php
    return ob_get_clean();
}

/* =====================================================
   SHOP PAGE
   ===================================================== */
function vmw_page_shop() {
    ob_start();
    ?>
    <section class="vm-hero">
      <div class="vm-container vm-hero-grid">
        <div class="vm-fade-in">
          <p class="vm-kicker">OUR CATALOG</p>
          <h1>Shop Quality Products at Wholesale Prices</h1>
          <p class="vm-lead">All items are brand new. No cart or checkout needed — call or message us to order.</p>
        </div>
        <div class="vm-hero-card vm-fade-in">
          <h2>Why VM Wholesale?</h2>
          <ul class="vm-check-list">
            <li>100% Brand New Products</li>
            <li>Great Prices on Popular Items</li>
            <li>Convenient Pickup in Mississauga</li>
            <li>Delivery Across the GTA</li>
            <li>New Deals Added Every Week</li>
            <li>Friendly, Responsive Service</li>
          </ul>
        </div>
      </div>
    </section>

    <section class="vm-feature-strip">
      <div class="vm-container">
        <div class="vm-feature-grid">
          <div class="vm-feature-item">
            <div class="vm-feature-icon">✓</div>
            <div class="vm-feature-text">All Items Brand New<small>Never used or refurbished</small></div>
          </div>
          <div class="vm-feature-item">
            <div class="vm-feature-icon">$</div>
            <div class="vm-feature-text">Wholesale Pricing<small>Below retail every day</small></div>
          </div>
          <div class="vm-feature-item">
            <div class="vm-feature-icon">📞</div>
            <div class="vm-feature-text">Call to Order<small>No cart or checkout</small></div>
          </div>
          <div class="vm-feature-item">
            <div class="vm-feature-icon">🚚</div>
            <div class="vm-feature-text">Pickup or Delivery<small>GTA-wide service</small></div>
          </div>
          <div class="vm-feature-item">
            <div class="vm-feature-icon">⭐</div>
            <div class="vm-feature-text">New Arrivals Weekly<small>Check back often</small></div>
          </div>
        </div>
      </div>
    </section>

    <section class="vm-section">
      <div class="vm-container">
        <div class="vm-section-header vm-fade-in">
          <h2>All <span class="highlight">Products</span></h2>
          <p>Browse our full catalog of brand new items available now. Call or message to order.</p>
        </div>
        [vm_product_grid limit="24" clearance="0"]
      </div>
    </section>
    <?php
    return ob_get_clean();
}

/* =====================================================
   CLEARANCE PAGE
   ===================================================== */
function vmw_page_clearance() {
    ob_start();
    ?>
    <section class="vm-hero">
      <div class="vm-container vm-hero-grid">
        <div class="vm-fade-in">
          <p class="vm-kicker">SPECIAL DEALS</p>
          <h1>Limited Quantity Deals &amp; Special Markdowns</h1>
          <p class="vm-lead">These deals move fast. Contact us to confirm availability before they're gone.</p>
        </div>
        <div class="vm-hero-card vm-fade-in">
          <h2>Why VM Wholesale?</h2>
          <ul class="vm-check-list">
            <li>100% Brand New Products</li>
            <li>Great Prices on Popular Items</li>
            <li>Convenient Pickup in Mississauga</li>
            <li>Delivery Across the GTA</li>
            <li>New Deals Added Every Week</li>
            <li>Friendly, Responsive Service</li>
          </ul>
        </div>
      </div>
    </section>

    <section class="vm-section vm-clearance-section">
      <div class="vm-container">
        <div class="vm-clearance-banner-full">
          <div class="vm-banner-kicker">Limited Time</div>
          <h2>Up to 50% Off Select Items</h2>
          <p>Clearance items are available in very limited quantities. Once they sell out, they're gone for good.</p>
        </div>

        <div class="vm-deal-grid">
          <div class="vm-deal-card">
            <div class="vm-deal-icon">🔥</div>
            <h4>Limited Stock</h4>
            <p>Items marked as clearance are available in very small quantities.</p>
          </div>
          <div class="vm-deal-card">
            <div class="vm-deal-icon">💰</div>
            <h4>Best Prices</h4>
            <p>Clearance items are priced to sell. These are our lowest prices available.</p>
          </div>
          <div class="vm-deal-card">
            <div class="vm-deal-icon">📞</div>
            <h4>Call to Order</h4>
            <p>No cart or checkout. Call us to check availability and reserve your item.</p>
          </div>
        </div>

        <div class="vm-section-header vm-fade-in">
          <h2>Clearance <span class="highlight">Items</span></h2>
          <p>Limited quantity deals at the best prices. Contact us to check availability.</p>
        </div>
        [vm_product_grid limit="24" clearance="1"]
      </div>
    </section>

    <section class="vm-section vm-contact-cta">
      <div class="vm-container vm-fade-in">
        <h2>Don't Miss Out</h2>
        <p>Clearance items sell quickly. Contact us now to check availability and secure your deal.</p>
        <div class="vm-actions">
          <a class="vm-button vm-button-red" href="tel:<?php echo esc_attr(VMW_PHONE_TEL); ?>">Call (647) 718-2948</a>
          <a class="vm-button vm-button-outline-blue" href="/contact/">Send a Message</a>
        </div>
      </div>
    </section>
    <?php
    return ob_get_clean();
}

/* =====================================================
   CONTACT PAGE
   ===================================================== */
function vmw_page_contact() {
    ob_start();
    ?>
    <section class="vm-hero">
      <div class="vm-container vm-hero-grid">
        <div class="vm-fade-in">
          <p class="vm-kicker">GET IN TOUCH</p>
          <h1>Get in Touch. We're Here to Help.</h1>
          <p class="vm-lead">Send us a message or call directly. We'll get back to you with availability and pricing.</p>
        </div>
        <div class="vm-hero-card vm-fade-in">
          <h2>Why VM Wholesale?</h2>
          <ul class="vm-check-list">
            <li>100% Brand New Products</li>
            <li>Great Prices on Popular Items</li>
            <li>Convenient Pickup in Mississauga</li>
            <li>Delivery Across the GTA</li>
            <li>New Deals Added Every Week</li>
            <li>Friendly, Responsive Service</li>
          </ul>
        </div>
      </div>
    </section>

    <section class="vm-section">
      <div class="vm-container">
        <!-- Contact Form on Top -->
        <div class="vm-contact-top-section vm-fade-in" style="max-width:800px;margin:0 auto 48px">
          <?php echo vmw_contact_form_html(); ?>
        </div>

        <!-- Info Cards Side by Side -->
        <div class="vm-contact-info-grid vm-fade-in">
          <!-- Card 1: Contact Information -->
          <div class="vm-info-card">
            <h3>Contact Information</h3>
            <ul class="vm-contact-list">
              <li>
                <span class="icon">📍</span>
                <div>
                  <strong>Address</strong>
                  <span><?php echo esc_html(VMW_ADDRESS); ?></span>
                </div>
              </li>
              <li>
                <span class="icon">📞</span>
                <div>
                  <strong>Phone</strong>
                  <a href="tel:<?php echo esc_attr(VMW_PHONE_TEL); ?>"><?php echo esc_html(VMW_PHONE_DISPLAY); ?></a>
                </div>
              </li>
              <li>
                <span class="icon">✉️</span>
                <div>
                  <strong>Email</strong>
                  <a href="mailto:info@vmwholesale.ca">info@vmwholesale.ca</a>
                </div>
              </li>
            </ul>
          </div>

          <!-- Card 2: Business Hours -->
          <div class="vm-info-card">
            <h3>Business Hours</h3>
            <ul class="vm-hours-list">
              <li>
                <span class="day">Monday – Friday</span>
                <span class="time">10:00 AM – 6:00 PM</span>
              </li>
              <li>
                <span class="day">Saturday</span>
                <span class="time">10:00 AM – 4:00 PM</span>
              </li>
              <li>
                <span class="day">Sunday</span>
                <span class="time">Closed</span>
              </li>
            </ul>
          </div>
        </div>

        <!-- Map Section at Bottom -->
        <div class="vm-contact-map-wrapper vm-fade-in" style="margin-top:48px">
          <div class="vm-map-container">
            <iframe 
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2890.3957245958315!2d-79.76189912382697!3d43.600407155694295!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x882b4122d64f0b35%3A0xe5a14d59a224a1b0!2s6389%20Mississauga%20Rd%2C%20Mississauga%2C%20ON%20L5N%201A5!5e0!3m2!1sen!2sca!4v1716500000000!5m2!1sen!2sca" 
              width="100%" 
              height="450" 
              style="border:0; border-radius: 12px; box-shadow: var(--vm-shadow);" 
              allowfullscreen="" 
              loading="lazy" 
              referrerpolicy="no-referrer-when-downgrade">
            </iframe>
          </div>
        </div>
      </div>
    </section>
    <?php
    return ob_get_clean();
}

/* =====================================================
   CONTACT FORM HTML (separated for reuse)
   ===================================================== */
function vmw_contact_form_html() {
    $message = '';
    $message_type = '';

    if (isset($_POST['vmw_contact_submit'])) {
        $result = vmw_handle_contact_form_submission();
        $message = $result['message'];
        $message_type = $result['type'];
    }

    ob_start();
    ?>
    <div class="vm-form-card">
      <h2>Send Us a Message</h2>
      <p style="color:var(--vm-text-light);margin-bottom:20px;line-height:1.6">Fill out the form below and we'll get back to you with pricing and availability.</p>
      <?php if ($message) : ?>
        <div class="vm-form-message vm-form-<?php echo esc_attr($message_type); ?>"><?php echo esc_html($message); ?></div>
      <?php endif; ?>
      <form method="post" action="">
        <?php wp_nonce_field('vmw_contact_form_action', 'vmw_contact_nonce'); ?>
        <p class="vm-hidden-field"><label>Website <input type="text" name="vmw_website" value="" tabindex="-1" autocomplete="off"></label></p>
        <div class="vm-form-row">
          <label for="vmw_name">Name *</label>
          <input id="vmw_name" name="vmw_name" type="text" required placeholder="Your full name">
        </div>
        <div class="vm-form-row">
          <label for="vmw_email">Email</label>
          <input id="vmw_email" name="vmw_email" type="email" placeholder="your@email.com">
        </div>
        <div class="vm-form-row">
          <label for="vmw_phone">Phone</label>
          <input id="vmw_phone" name="vmw_phone" type="tel" placeholder="(647) 555-0123">
        </div>
        <div class="vm-form-row">
          <label for="vmw_item">Item Interested In</label>
          <input id="vmw_item" name="vmw_item" type="text" placeholder="e.g. Air fryer, TV, appliance">
        </div>
        <div class="vm-form-row">
          <label for="vmw_message">Message *</label>
          <textarea id="vmw_message" name="vmw_message" rows="5" required placeholder="Tell us what you're looking for..."></textarea>
        </div>
        <button class="vm-button vm-button-primary" type="submit" name="vmw_contact_submit" value="1">Submit Inquiry</button>
      </form>
    </div>
    <?php
    return ob_get_clean();
}

function vmw_add_product_meta_boxes() {
    add_meta_box(
        'vmw_product_details',
        'VM Item Details',
        'vmw_render_product_meta_box',
        'vm_product',
        'normal',
        'high'
    );
}

function vmw_render_product_meta_box($post) {
    wp_nonce_field('vmw_save_product_meta', 'vmw_product_meta_nonce');
    $price = get_post_meta($post->ID, '_vmw_price', true);
    $regular_price = get_post_meta($post->ID, '_vmw_regular_price', true);
    $availability = get_post_meta($post->ID, '_vmw_availability', true);
    $clearance = get_post_meta($post->ID, '_vmw_clearance', true);
    ?>
    <style>
      .vmw-admin-field { margin: 0 0 14px; }
      .vmw-admin-field label { display: block; font-weight: 600; margin-bottom: 5px; }
      .vmw-admin-field input[type="text"] { width: 100%; max-width: 460px; }
      .vmw-help { color: #646970; margin-top: 4px; }
    </style>
    <div class="vmw-admin-field">
      <label for="vmw_price">Sale price</label>
      <input type="text" id="vmw_price" name="vmw_price" value="<?php echo esc_attr($price); ?>" placeholder="$99.00" />
      <p class="vmw-help">Shown on the item card. Text is allowed, for example: Call for price.</p>
    </div>
    <div class="vmw-admin-field">
      <label for="vmw_regular_price">Regular retail price (optional)</label>
      <input type="text" id="vmw_regular_price" name="vmw_regular_price" value="<?php echo esc_attr($regular_price); ?>" placeholder="$129.00" />
    </div>
    <div class="vmw-admin-field">
      <label for="vmw_availability">Availability note</label>
      <input type="text" id="vmw_availability" name="vmw_availability" value="<?php echo esc_attr($availability); ?>" placeholder="In stock / Limited quantity / Pickup available" />
    </div>
    <div class="vmw-admin-field">
      <label>
        <input type="checkbox" name="vmw_clearance" value="1" <?php checked($clearance, '1'); ?> />
        Show this item on the Clearance page
      </label>
    </div>
    <p class="vmw-help"><strong>Photo:</strong> use the Featured Image box on this screen to add the item photo.</p>
    <?php
}

function vmw_save_product_meta($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!isset($_POST['vmw_product_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['vmw_product_meta_nonce'])), 'vmw_save_product_meta')) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $price = isset($_POST['vmw_price']) ? sanitize_text_field(wp_unslash($_POST['vmw_price'])) : '';
    $regular_price = isset($_POST['vmw_regular_price']) ? sanitize_text_field(wp_unslash($_POST['vmw_regular_price'])) : '';
    $availability = isset($_POST['vmw_availability']) ? sanitize_text_field(wp_unslash($_POST['vmw_availability'])) : '';
    $clearance = isset($_POST['vmw_clearance']) ? '1' : '0';

    update_post_meta($post_id, '_vmw_price', $price);
    update_post_meta($post_id, '_vmw_regular_price', $regular_price);
    update_post_meta($post_id, '_vmw_availability', $availability);
    update_post_meta($post_id, '_vmw_clearance', $clearance);
}

function vmw_product_columns($columns) {
    $new = array();
    foreach ($columns as $key => $label) {
        $new[$key] = $label;
        if ($key === 'title') {
            $new['vmw_price'] = 'Price';
            $new['vmw_clearance'] = 'Clearance';
        }
    }
    return $new;
}

function vmw_product_column_content($column, $post_id) {
    if ($column === 'vmw_price') {
        echo esc_html(vmw_price_text(get_post_meta($post_id, '_vmw_price', true)));
    }
    if ($column === 'vmw_clearance') {
        echo get_post_meta($post_id, '_vmw_clearance', true) === '1' ? 'Yes' : 'No';
    }
}

function vmw_product_grid_shortcode($atts) {
    $atts = shortcode_atts(array(
        'limit' => 12,
        'clearance' => 'all',
    ), $atts, 'vm_product_grid');

    $limit = max(1, min(50, absint($atts['limit'])));
    $clearance = strtolower(sanitize_text_field($atts['clearance']));

    $args = array(
        'post_type' => 'vm_product',
        'post_status' => 'publish',
        'posts_per_page' => $limit,
        'orderby' => 'date',
        'order' => 'DESC',
    );

    if (in_array($clearance, array('1', 'yes', 'true'), true)) {
        $args['meta_query'] = array(
            array(
                'key' => '_vmw_clearance',
                'value' => '1',
                'compare' => '=',
            ),
        );
    } elseif (in_array($clearance, array('0', 'no', 'false'), true)) {
        $args['meta_query'] = array(
            'relation' => 'OR',
            array(
                'key' => '_vmw_clearance',
                'compare' => 'NOT EXISTS',
            ),
            array(
                'key' => '_vmw_clearance',
                'value' => '1',
                'compare' => '!=',
            ),
        );
    }

    $query = new WP_Query($args);
    ob_start();

    if (!$query->have_posts()) {
        echo '<div class="vm-empty"><h3>Items are being added.</h3><p>Call VM Wholesale at <a href="tel:' . esc_attr(VMW_PHONE_TEL) . '">' . esc_html(VMW_PHONE_DISPLAY) . '</a> for the latest available deals.</p></div>';
        return ob_get_clean();
    }

    echo '<div class="vm-product-grid">';
    while ($query->have_posts()) {
        $query->the_post();
        $post_id = get_the_ID();
        $price = vmw_price_text(get_post_meta($post_id, '_vmw_price', true));
        $regular_price = vmw_price_text(get_post_meta($post_id, '_vmw_regular_price', true));
        $availability = get_post_meta($post_id, '_vmw_availability', true);
        $is_clearance = get_post_meta($post_id, '_vmw_clearance', true) === '1';
        $has_savings = !empty($regular_price) && $regular_price !== $price && $regular_price !== 'Call for price';
        ?>
        <article class="vm-product-card vm-fade-in">
          <div class="vm-product-image">
            <?php if (has_post_thumbnail()) : ?>
              <?php the_post_thumbnail('medium_large'); ?>
            <?php else : ?>
              <div class="vm-product-placeholder">VM</div>
            <?php endif; ?>
            <?php if ($is_clearance) : ?>
              <span class="vm-badge vm-badge-top-right vm-badge-clearance">Clearance</span>
            <?php endif; ?>
            <?php if ($has_savings && !$is_clearance) : ?>
              <span class="vm-badge vm-badge-top-left vm-badge-deal">Best Deal</span>
            <?php endif; ?>
          </div>
          <div class="vm-product-body">
            <h3><?php the_title(); ?></h3>
            <div class="vm-price-row">
              <span class="vm-price"><?php echo esc_html($price); ?></span>
              <?php if ($has_savings) : ?>
                <span class="vm-regular-price"><?php echo esc_html($regular_price); ?></span>
              <?php endif; ?>
            </div>
            <?php if (!empty($availability)) : ?>
              <p class="vm-availability"><?php echo esc_html($availability); ?></p>
            <?php endif; ?>
            <div class="vm-product-excerpt"><?php echo wp_kses_post(wp_trim_words(get_the_excerpt() ?: get_the_content(), 18)); ?></div>
            <a class="vm-button vm-button-small <?php echo $is_clearance ? 'vm-button-red' : 'vm-button-primary'; ?>" href="tel:<?php echo esc_attr(VMW_PHONE_TEL); ?>">Call to Order</a>
          </div>
        </article>
        <?php
    }
    echo '</div>';
    wp_reset_postdata();

    return ob_get_clean();
}

function vmw_price_text($value) {
    $value = trim((string) $value);
    if ($value === '') {
        return 'Call for price';
    }

    $numeric = str_replace(array('$', ',', ' '), '', $value);
    if (is_numeric($numeric)) {
        return '$' . number_format((float) $numeric, 2);
    }

    return $value;
}

function vmw_contact_form_shortcode() {
    return vmw_contact_form_html();
}

function vmw_handle_contact_form_submission() {
    if (!isset($_POST['vmw_contact_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['vmw_contact_nonce'])), 'vmw_contact_form_action')) {
        return array('type' => 'error', 'message' => 'Security check failed. Please refresh the page and try again.');
    }

    $honeypot = isset($_POST['vmw_website']) ? trim((string) wp_unslash($_POST['vmw_website'])) : '';
    if ($honeypot !== '') {
        return array('type' => 'success', 'message' => 'Thank you. Your message has been received.');
    }

    $name = isset($_POST['vmw_name']) ? sanitize_text_field(wp_unslash($_POST['vmw_name'])) : '';
    $email = isset($_POST['vmw_email']) ? sanitize_email(wp_unslash($_POST['vmw_email'])) : '';
    $phone = isset($_POST['vmw_phone']) ? sanitize_text_field(wp_unslash($_POST['vmw_phone'])) : '';
    $item = isset($_POST['vmw_item']) ? sanitize_text_field(wp_unslash($_POST['vmw_item'])) : '';
    $body_message = isset($_POST['vmw_message']) ? sanitize_textarea_field(wp_unslash($_POST['vmw_message'])) : '';

    if ($name === '' || $body_message === '') {
        return array('type' => 'error', 'message' => 'Please add your name and message.');
    }
    if ($email === '' && $phone === '') {
        return array('type' => 'error', 'message' => 'Please add an email or phone number so we can reply.');
    }
    if ($email !== '' && !is_email($email)) {
        return array('type' => 'error', 'message' => 'Please enter a valid email address.');
    }

    $to = get_option('admin_email');
    $subject = 'VM Wholesale Website Inquiry from ' . $name;
    $mail_body = "New inquiry from VM Wholesale website\n\n";
    $mail_body .= "Name: {$name}\n";
    $mail_body .= "Email: {$email}\n";
    $mail_body .= "Phone: {$phone}\n";
    $mail_body .= "Item: {$item}\n\n";
    $mail_body .= "Message:\n{$body_message}\n";

    $headers = array('Content-Type: text/plain; charset=UTF-8');
    if ($email !== '') {
        $headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
    }

    $sent = wp_mail($to, $subject, $mail_body, $headers);
    if (!$sent) {
        return array('type' => 'error', 'message' => 'Message could not be sent. Please call VM Wholesale directly.');
    }

    return array('type' => 'success', 'message' => 'Thank you. Your message has been sent.');
}

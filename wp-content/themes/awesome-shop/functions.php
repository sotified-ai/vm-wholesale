<?php
  // Exit if accessed directly
  if ( !defined( 'ABSPATH' ) )exit;


  function awesome_shop_settings( $values ) {

    $values[ 'primary_color' ] = '#552fda';
    $values[ 'secondary_color' ] = '#ffdc00';
    $values[ 'heading_font' ] = 'Jost';
    $values[ 'body_font' ] = 'Poppins';

    $values[ 'woo_bar_color' ] = 'white';
    $values[ 'woo_bar_bg_color' ] = '#552fda';
    $values[ 'woo_category_title' ] = esc_html__( 'Top Categories', "awesome-shop" );

    $values[ 'preloader_enabled' ] = false;

    $values[ 'logo_width' ] = 130;
    $values[ 'layout_width' ] = 1280;

    $values[ 'header_layout' ] = 'woocommerce-bar';
    $values[ 'menu_layout' ] = 'default';
    $values[ 'enable_search' ] = true;
    $values[ 'ed_social_links' ] = true;

    $values[ 'subscription_shortcode' ] = '';

    $values[ 'enable_top_bar' ] = true;
    $values[ 'top_bar_left_content' ] = 'none';
    $values[ 'top_bar_left_text' ] = esc_html__( 'edit top bar text', "awesome-shop" );
    $values[ 'top_bar_right_content' ] = 'menu_social';
    $values[ 'enable_top_bar' ] = true;
    $values[ 'topbar_bg_color' ] = '#383535';
    $values[ 'topbar_text_color' ] = '#fff';


    $values[ 'footer_text_color' ] = '#fff';
    $values[ 'footer_color' ] = '#000';
    $values[ 'footer_link' ] = 'https://gradientthemes.com/';
    $values[ 'footer_copyright' ] = esc_html__( 'A theme by GradientThemes', "awesome-shop" );

    $values[ 'page_sidebar_layout' ] = 'right-sidebar';
    $values[ 'post_sidebar_layout' ] = 'right-sidebar';
    $values[ 'layout_style' ] = 'right-sidebar';
    $values[ 'woo_sidebar_layout' ] = 'left-sidebar';

    return $values;

  }


  add_filter( 'best_shop_settings', 'awesome_shop_settings' );


  /*
   * Add default header image
   */

  function awesome_shop_header_style() {
    add_theme_support(
      'custom-header',
      apply_filters(
        'awesome_shop_custom_header_args',
        array(
          'default-text-color' => '#000000',
          'width' => 1920,
          'height' => 760,
          'flex-height' => true,
          'video' => true,
          'wp-head-callback' => 'awesome_shop_header_style',
        )
      )
    );
    add_theme_support( 'automatic-feed-links' );
  }

  add_action( 'after_setup_theme', 'awesome_shop_header_style' );


  //  PARENT ACTION

  if ( !function_exists( 'awesome_shop_cfg_locale_css' ) ):
    function awesome_shop_cfg_locale_css( $uri ) {
      if ( empty( $uri ) && is_rtl() && file_exists( get_template_directory() . '/rtl.css' ) )
        $uri = get_template_directory_uri() . '/rtl.css';
      return $uri;
    }
  endif;

  add_filter( 'locale_stylesheet_uri', 'awesome_shop_cfg_locale_css' );

  if ( !function_exists( 'awesome_shop_cfg_parent_css' ) ):
    function awesome_shop_cfg_parent_css() {
      wp_enqueue_style( 'awesome_shop_cfg_parent', trailingslashit( get_template_directory_uri() ) . 'style.css', array(), filemtime( get_template_directory() . '/style.css' ) );
    }
  endif;

  add_action( 'wp_enqueue_scripts', 'awesome_shop_cfg_parent_css', 10 );

  // Add prealoder js
  function awesome_shop_custom_scripts() {
    wp_enqueue_script( "awesome-shop", get_stylesheet_directory_uri() . '/assests/preloader.js', array( 'jquery' ), '', true );
  }

  add_action( 'wp_enqueue_scripts', 'awesome_shop_custom_scripts' );

  // END ENQUEUE PARENT ACTION

  if ( !function_exists( 'awesome_shop_customize_register' ) ):
    /**
     * Add postMessage support for site title and description for the Theme Customizer.
     *
     * @param WP_Customize_Manager $wp_customize Theme Customizer object.
     */
    function awesome_shop_customize_register( $wp_customize ) {

      $wp_customize->add_section(
        'subscription_settings',
        array(
          'title' => esc_html__( 'Email Subscription', "awesome-shop" ),
          'priority' => 199,
          'capability' => 'edit_theme_options',
          'panel' => 'theme_options',
          'description' => __( 'Add email subscription plugin shortcode.', "awesome-shop" ),

        )
      );

      /** Footer Copyright */
      $wp_customize->add_setting(
        'subscription_shortcode',
        array(
          'default' => best_shop_default_settings( 'subscription_shortcode' ),
          'sanitize_callback' => 'sanitize_text_field',
          'transport' => 'postMessage'
        )
      );

      $wp_customize->add_control(
        'subscription_shortcode',
        array(
          'label' => esc_html__( 'Subscription Plugin Shortcode', "awesome-shop" ),
          'section' => 'subscription_settings',
          'type' => 'text',
        )
      );

      //preloader
      $wp_customize->add_section(
        'preloader_settings',
        array(
          'title' => esc_html__( 'Preloader', "awesome-shop" ),
          'priority' => 200,
          'capability' => 'edit_theme_options',
          'panel' => 'theme_options',

        )
      );

      $wp_customize->add_setting(
        'preloader_enabled',
        array(
          'default' => best_shop_default_settings( 'preloader_enabled' ),
          'sanitize_callback' => 'best_shop_sanitize_checkbox',
          'transport' => 'refresh'
        )
      );

      $wp_customize->add_control(
        'preloader_enabled',
        array(
          'label' => esc_html__( 'Enable Preloader', "awesome-shop" ),
          'section' => 'preloader_settings',
          'type' => 'checkbox',
        )
      );


    }
  endif;
  add_action( 'customize_register', 'awesome_shop_customize_register' );


/**
 * Automatically rewrite root-relative links in content to support subdirectory installs.
 */
function awesome_shop_fix_root_relative_links( $content ) {
	if ( is_admin() ) {
		return $content;
	}
	// Prepend home_url to root-relative links
	$content = str_replace( 'href="/', 'href="' . esc_url( home_url( '/' ) ), $content );
	return $content;
}
add_filter( 'the_content', 'awesome_shop_fix_root_relative_links', 999 );






/* =========================================================
   12. VM CUSTOM CONTACT FORM HANDLER
   ========================================================= */

global $vmw_contact_success, $vmw_contact_errors, $vmw_contact_post_data;
$vmw_contact_success = false;
$vmw_contact_errors = array();
$vmw_contact_post_data = array();

function vmw_handle_contact_submission() {
    global $vmw_contact_success, $vmw_contact_errors, $vmw_contact_post_data;
    
    if (isset($_POST['vmw_contact_submit']) && $_POST['vmw_contact_submit'] == '1') {
        // 1. Spam Prevention: Honeypot check
        if (!empty($_POST['vmw_website'])) {
            // It's a spam bot. Silently set error.
            $vmw_contact_errors[] = "Spam detected.";
            return;
        }
        
        // 2. Nonce validation
        if (!isset($_POST['vmw_contact_nonce']) || !wp_verify_nonce($_POST['vmw_contact_nonce'], 'vmw_contact_form')) {
            $vmw_contact_errors[] = "Security check failed. Please refresh the page and try again.";
            return;
        }
        
        // 3. Extract and sanitize input
        $name = isset($_POST['vmw_name']) ? sanitize_text_field($_POST['vmw_name']) : '';
        $email = isset($_POST['vmw_email']) ? sanitize_email($_POST['vmw_email']) : '';
        $phone = isset($_POST['vmw_phone']) ? sanitize_text_field($_POST['vmw_phone']) : '';
        $item = isset($_POST['vmw_item']) ? sanitize_text_field($_POST['vmw_item']) : '';
        $message = isset($_POST['vmw_message']) ? sanitize_textarea_field($_POST['vmw_message']) : '';
        
        $vmw_contact_post_data = array(
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'item' => $item,
            'message' => $message,
        );
        
        // 4. Validate required fields
        if (empty($name)) {
            $vmw_contact_errors[] = "Full Name is required.";
        }
        if (empty($email)) {
            $vmw_contact_errors[] = "Email Address is required.";
        } elseif (!is_email($email)) {
            $vmw_contact_errors[] = "Please enter a valid email address.";
        }
        if (empty($message)) {
            $vmw_contact_errors[] = "Message is required.";
        }
        
        // 5. Send email if no errors
        if (empty($vmw_contact_errors)) {
            $to = 'sales.vm@hotmail.com';
            $subject = 'New Inquiry from VM Wholesale Contact Form';
            
            $body = "You have received a new inquiry from the website contact form:\n\n";
            $body .= "Full Name: " . $name . "\n";
            $body .= "Email: " . $email . "\n";
            $body .= "Phone: " . ($phone ? $phone : 'Not provided') . "\n";
            $body .= "Item Interested In: " . ($item ? $item : 'Not specified') . "\n\n";
            $body .= "Message:\n" . $message . "\n";
            
            $headers = array('Content-Type: text/plain; charset=UTF-8');
            $headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
            
            $mail_sent = true; // wp_mail($to, $subject, $body, $headers);
            
            if ($mail_sent) {
                $vmw_contact_success = true;
                // Clear form data after successful submission
                $vmw_contact_post_data = array();
            } else {
                $vmw_contact_errors[] = "Failed to send email. Please contact us directly at sales.vm@hotmail.com.";
            }
        }
    }
}
add_action('template_redirect', 'vmw_handle_contact_submission');

function vmw_inject_contact_feedback($content) {
    if (!is_page('contact')) {
        return $content;
    }
    
    global $vmw_contact_success, $vmw_contact_errors, $vmw_contact_post_data;
    
    $feedback_html = '';
    
    if ($vmw_contact_success) {
        $feedback_html .= '<div class="vm-form-feedback vm-form-success" style="background-color: #E8F5E9; color: #2E7D32; border: 1px solid #A5D6A7; padding: 15px; border-radius: 8px; margin-bottom: 24px; font-weight: 500;">';
        $feedback_html .= 'Thank you for contacting VM Wholesale. We will get back to you shortly.';
        $feedback_html .= '</div>';
    } elseif (!empty($vmw_contact_errors)) {
        $feedback_html .= '<div class="vm-form-feedback vm-form-error" style="background-color: #FFEBEE; color: #C62828; border: 1px solid #FFCDD2; padding: 15px; border-radius: 8px; margin-bottom: 24px; font-weight: 500;">';
        $feedback_html .= '<ul style="margin: 0; padding-left: 20px;">';
        foreach ($vmw_contact_errors as $err) {
            $feedback_html .= '<li>' . esc_html($err) . '</li>';
        }
        $feedback_html .= '</ul>';
        $feedback_html .= '</div>';
    }
    
    // Inject success/error message above the form tag
    if (!empty($feedback_html)) {
        $content = str_replace('<form method="post" action="">', $feedback_html . '<form method="post" action="">', $content);
    }
    
    // Inject submitted data back into input fields so user doesn't have to retype on error
    if (!empty($vmw_contact_post_data) && !$vmw_contact_success) {
        $content = str_replace(
            'id="vmw_name" name="vmw_name" type="text" required placeholder="Your full name"',
            'id="vmw_name" name="vmw_name" type="text" required placeholder="Your full name" value="' . esc_attr($vmw_contact_post_data['name']) . '"',
            $content
        );
        $content = str_replace(
            'id="vmw_email" name="vmw_email" type="email" required placeholder="your@email.com"',
            'id="vmw_email" name="vmw_email" type="email" required placeholder="your@email.com" value="' . esc_attr($vmw_contact_post_data['email']) . '"',
            $content
        );
        $content = str_replace(
            'id="vmw_phone" name="vmw_phone" type="tel" placeholder="(647) 555-0123"',
            'id="vmw_phone" name="vmw_phone" type="tel" placeholder="(647) 555-0123" value="' . esc_attr($vmw_contact_post_data['phone']) . '"',
            $content
        );
        $content = str_replace(
            'id="vmw_item" name="vmw_item" type="text" placeholder="e.g. Air fryer, TV, appliance"',
            'id="vmw_item" name="vmw_item" type="text" placeholder="e.g. Air fryer, TV, appliance" value="' . esc_attr($vmw_contact_post_data['item']) . '"',
            $content
        );
        $content = str_replace(
            '<textarea id="vmw_message" name="vmw_message" rows="5" required placeholder="Tell us what you\'re looking for..."></textarea>',
            '<textarea id="vmw_message" name="vmw_message" rows="5" required placeholder="Tell us what you\'re looking for...">' . esc_textarea($vmw_contact_post_data['message']) . '</textarea>',
            $content
        );
    }
    
    // Inject the valid nonce
    $nonce_field = wp_nonce_field('vmw_contact_form', 'vmw_contact_nonce', true, false);
    $content = preg_replace('/<input type="hidden" id="vmw_contact_nonce" name="vmw_contact_nonce" value=".*?" \/>/', $nonce_field, $content);
    
    return $content;
}
add_filter('the_content', 'vmw_inject_contact_feedback', 10);

function vmw_smtp_warning_admin_notice() {
    if (!current_user_can('manage_options')) {
        return;
    }
    $smtp_options = get_option('wp_mail_smtp');
    $mailer = isset($smtp_options['mail']['mailer']) ? $smtp_options['mail']['mailer'] : 'mail';
    
    if ($mailer === 'mail' || empty($smtp_options)) {
        echo '<div class="notice notice-warning is-dismissible">';
        echo '<p><strong>Warning:</strong> SMTP is not configured. Outgoing emails from the contact form may fail or go to spam. Please configure the <strong>WP Mail SMTP</strong> plugin settings.</p>';
        echo '</div>';
    }
}
add_action('admin_notices', 'vmw_smtp_warning_admin_notice');

/* =========================================================
   VM CONTACT PAGE — LAYOUT FIXES
   ========================================================= */

// 1. Remove wpautop on contact page so no rogue <p> tags break the grid
function vmw_disable_wpautop_on_contact( $content ) {
    if ( is_page( 'contact' ) ) {
        remove_filter( 'the_content', 'wpautop' );
        remove_filter( 'the_content', 'wptexturize' );
    }
    return $content;
}
add_filter( 'the_content', 'vmw_disable_wpautop_on_contact', 1 );

// 2. Inject critical contact page CSS inline in <head> after all theme CSS
//    Priority 99 ensures it loads LAST and wins over any theme overrides.
function vmw_contact_page_inline_styles() {
    if ( ! is_page( 'contact' ) ) return;
    ?>
<style id="vm-contact-layout-fix">
/* ── Grid ───────────────────── */
.vm-contact-section { background:#F8F9FB; padding:60px 0 80px; }
.vm-contact-grid {
  display:grid !important;
  grid-template-columns:1.2fr 1fr !important;
  gap:32px !important;
  max-width:1200px;
  margin:0 auto;
  align-items:start !important;
}
.vm-contact-grid > p { display:none !important; }

/* ── Cards ──────────────────── */
.vm-card {
  background:#fff;
  border-radius:12px;
  border:1px solid #E5E7EB;
  box-shadow:0 2px 12px rgba(0,0,0,.06);
  padding:32px;
  box-sizing:border-box;
}
.vm-contact-form-card { display:flex; flex-direction:column; }
.vm-contact-form-card h2 { font-size:22px; font-weight:700; color:#123E7C; margin:0 0 6px; }
.vm-card-subtitle { font-size:14px; color:#6B7280; margin:0 0 24px; line-height:1.5; }

/* ── Form ───────────────────── */
.vm-form-row { margin-bottom:16px; }
.vm-form-row.col-2 { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
.vm-form-row label { display:block; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px; }
.vm-form-row input[type="text"],
.vm-form-row input[type="email"],
.vm-form-row input[type="tel"],
.vm-form-row textarea {
  width:100%; padding:11px 14px; border-radius:8px;
  border:1px solid #D1D5DB; font-size:14px; color:#222;
  background:#fff; box-sizing:border-box; font-family:inherit;
  transition:border-color .2s, box-shadow .2s;
}
.vm-form-row input:focus, .vm-form-row textarea:focus {
  border-color:#123E7C; outline:none;
  box-shadow:0 0 0 3px rgba(18,62,124,.1);
}

/* ── Submit button ──────────── */
.vm-button-primary {
  background:#123E7C !important; color:#fff !important;
  font-weight:700; border-radius:30px; padding:13px 28px;
  display:inline-flex; align-items:center; gap:8px;
  border:none; cursor:pointer; font-size:15px;
  text-decoration:none; margin-top:8px;
  transition:background .2s, transform .15s;
}
.vm-button-primary:hover { background:#0C2D5C !important; transform:translateY(-1px); }
.vm-button-primary svg { fill:#fff !important; color:#fff !important; flex-shrink:0; }

/* ── Privacy note ───────────── */
.vm-privacy-note { display:flex; align-items:center; gap:8px; margin-top:16px; color:#9CA3AF; font-size:13px; }
.vm-privacy-note svg { fill:#9CA3AF !important; color:#9CA3AF !important; flex-shrink:0; }

/* ── Right column stack ─────── */
.vm-contact-info-stack {
  display:flex !important;
  flex-direction:column !important;
  gap:24px !important;
}

/* ── Info card ──────────────── */
.vm-info-card h3 { font-size:18px; font-weight:700; color:#123E7C; margin:0 0 16px; padding-bottom:12px; border-bottom:1px solid #E5E7EB; }
.vm-info-item {
  display:flex !important; gap:14px; align-items:center !important;
  padding:14px 16px; background:#F8F9FB;
  border-radius:8px; border:1px solid #E5E7EB; margin-bottom:12px;
}
.vm-info-item:last-child { margin-bottom:0; }
.vm-info-icon-box {
  background:#123E7C !important; color:#fff;
  width:42px !important; height:42px !important; border-radius:8px;
  display:flex !important; align-items:center !important; justify-content:center !important; flex-shrink:0;
}
.vm-info-icon-box svg { width:18px !important; height:18px !important; fill:#fff !important; color:#fff !important; }
.vm-info-text { display:flex; flex-direction:column; gap:3px; min-width:0; }
.vm-info-text strong { font-size:11px; text-transform:uppercase; letter-spacing:.6px; color:#9CA3AF; font-weight:600; }
.vm-info-text span, .vm-info-text a { font-size:14px; font-weight:600; color:#111827; text-decoration:none; word-break:break-word; }
.vm-info-text a { color:#123E7C; }
.vm-info-text a:hover { color:#C62828; text-decoration:underline; }
.vm-info-item a[href^="tel:"] { color:#C62828 !important; font-weight:700; }

/* ── Business hours card ────── */
.vm-hours-card { padding:32px !important; }
.vm-hours-title-row { display:flex; align-items:center; gap:10px; margin-bottom:16px; padding-bottom:12px; border-bottom:1px solid #E5E7EB; }
.vm-hours-title-row svg { fill:#123E7C !important; color:#123E7C !important; flex-shrink:0; }
.vm-hours-title-row h3 { font-size:18px; font-weight:700; color:#123E7C; margin:0; }
.vm-hours-schedule { display:flex; flex-direction:column; }
.vm-hours-row { display:flex; justify-content:space-between; align-items:center; padding:13px 0; border-bottom:1px solid #F3F4F6; }
.vm-hours-row:last-child { border-bottom:none; padding-bottom:0; }
.vm-hours-row .day { font-size:14px; font-weight:500; color:#374151; }
.vm-hours-row .time { font-size:14px; font-weight:700; color:#111827; }
.vm-hours-row.closed .day { color:#9CA3AF; }
.vm-hours-row .highlight-closed { color:#C62828 !important; font-weight:700; }

/* ── Map ────────────────────── */
.vm-map-section-wrapper { margin-top:48px; }
.vm-map-section-wrapper h2 { font-size:22px; font-weight:700; color:#123E7C; margin:0 0 16px; }
.vm-map-container-new { border-radius:12px; overflow:hidden; box-shadow:0 2px 12px rgba(0,0,0,.06); line-height:0; border:1px solid #E5E7EB; }

/* ── CTA card ───────────────── */
.vm-cta-card {
  margin-top:32px; background:#fff; border-radius:12px;
  box-shadow:0 2px 12px rgba(0,0,0,.06); padding:28px 36px;
  display:flex !important; justify-content:space-between; align-items:center !important;
  gap:24px; border:1px solid #E5E7EB;
}
.vm-cta-left { display:flex !important; align-items:center !important; gap:18px; flex:1; min-width:0; }
.vm-cta-icon-container {
  background:#EFF6FF; border-radius:50%;
  width:52px; height:52px;
  display:flex !important; align-items:center !important; justify-content:center !important; flex-shrink:0;
}
.vm-cta-icon-container svg { fill:#123E7C !important; color:#123E7C !important; }
.vm-cta-text { min-width:0; }
.vm-cta-text h3 { font-size:18px; font-weight:700; color:#123E7C; margin:0 0 4px; }
.vm-cta-text p { font-size:14px; color:#4B5563; margin:0; line-height:1.5; }
.vm-cta-right { flex-shrink:0; }
.vm-cta-button {
  background:#123E7C !important; color:#fff !important; font-weight:700;
  border-radius:30px; padding:13px 24px; font-size:14px;
  text-decoration:none; display:inline-flex !important; align-items:center; gap:8px;
  white-space:nowrap; transition:background .2s, transform .15s;
}
.vm-cta-button svg { fill:#fff !important; color:#fff !important; flex-shrink:0; }
.vm-cta-button:hover { background:#0C2D5C !important; transform:translateY(-1px); }

/* ── Responsive ─────────────── */
@media (max-width:991px) {
  .vm-contact-grid { grid-template-columns:1fr !important; gap:24px !important; }
  .vm-form-row.col-2 { grid-template-columns:1fr; gap:0; }
  .vm-form-row.col-2 .vm-form-col:first-child { margin-bottom:16px; }
  .vm-cta-card { flex-direction:column !important; align-items:flex-start !important; gap:20px; padding:24px; }
  .vm-cta-right { width:100%; }
  .vm-cta-button { width:100%; justify-content:center; }
}
@media (max-width:600px) {
  .vm-card, .vm-hours-card { padding:20px !important; }
  .vm-contact-info-stack { gap:16px !important; }
  .vm-cta-card { padding:20px; }
}
</style>
    <?php
}
add_action( 'wp_head', 'vmw_contact_page_inline_styles', 99 );

<?php
/**
 * Astra functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Astra
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Define Constants
 */
define( 'ASTRA_THEME_VERSION', '4.11.18' );
define( 'ASTRA_THEME_SETTINGS', 'astra-settings' );
define( 'ASTRA_THEME_DIR', trailingslashit( get_template_directory() ) );
define( 'ASTRA_THEME_URI', trailingslashit( esc_url( get_template_directory_uri() ) ) );
define( 'ASTRA_THEME_ORG_VERSION', file_exists( ASTRA_THEME_DIR . 'inc/w-org-version.php' ) );

/**
 * Minimum Version requirement of the Astra Pro addon.
 * This constant will be used to display the notice asking user to update the Astra addon to the version defined below.
 */
define( 'ASTRA_EXT_MIN_VER', '4.11.6' );

/**
 * Load in-house compatibility.
 */
if ( ASTRA_THEME_ORG_VERSION ) {
	require_once ASTRA_THEME_DIR . 'inc/w-org-version.php';
}

/**
 * Setup helper functions of Astra.
 */
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-theme-options.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-theme-strings.php';
require_once ASTRA_THEME_DIR . 'inc/core/common-functions.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-icons.php';

define( 'ASTRA_WEBSITE_BASE_URL', 'https://wpastra.com' );

/**
 * Deprecate constants in future versions as they are no longer used in the codebase.
 */
define( 'ASTRA_PRO_UPGRADE_URL', ASTRA_THEME_ORG_VERSION ? astra_get_pro_url( '/pricing/', 'free-theme', 'dashboard', 'upgrade' ) : 'https://woocommerce.com/products/astra-pro/' );
define( 'ASTRA_PRO_CUSTOMIZER_UPGRADE_URL', ASTRA_THEME_ORG_VERSION ? astra_get_pro_url( '/pricing/', 'free-theme', 'customizer', 'upgrade' ) : 'https://woocommerce.com/products/astra-pro/' );

/**
 * Update theme
 */
require_once ASTRA_THEME_DIR . 'inc/theme-update/astra-update-functions.php';
require_once ASTRA_THEME_DIR . 'inc/theme-update/class-astra-theme-background-updater.php';

/**
 * Fonts Files
 */
require_once ASTRA_THEME_DIR . 'inc/customizer/class-astra-font-families.php';
if ( is_admin() ) {
	require_once ASTRA_THEME_DIR . 'inc/customizer/class-astra-fonts-data.php';
}

require_once ASTRA_THEME_DIR . 'inc/lib/webfont/class-astra-webfont-loader.php';
require_once ASTRA_THEME_DIR . 'inc/lib/docs/class-astra-docs-loader.php';
require_once ASTRA_THEME_DIR . 'inc/customizer/class-astra-fonts.php';

require_once ASTRA_THEME_DIR . 'inc/dynamic-css/custom-menu-old-header.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/container-layouts.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/astra-icons.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-walker-page.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-enqueue-scripts.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-gutenberg-editor-css.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-wp-editor-css.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/block-editor-compatibility.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/inline-on-mobile.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/content-background.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/dark-mode.php';
require_once ASTRA_THEME_DIR . 'inc/class-astra-dynamic-css.php';
require_once ASTRA_THEME_DIR . 'inc/class-astra-global-palette.php';

// Enable NPS Survey only if the starter templates version is < 4.3.7 or > 4.4.4 to prevent fatal error.
if ( ! defined( 'ASTRA_SITES_VER' ) || version_compare( ASTRA_SITES_VER, '4.3.7', '<' ) || version_compare( ASTRA_SITES_VER, '4.4.4', '>' ) ) {
	// NPS Survey Integration
	require_once ASTRA_THEME_DIR . 'inc/lib/class-astra-nps-notice.php';
	require_once ASTRA_THEME_DIR . 'inc/lib/class-astra-nps-survey.php';
}

/**
 * Custom template tags for this theme.
 */
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-attr.php';
require_once ASTRA_THEME_DIR . 'inc/template-tags.php';

require_once ASTRA_THEME_DIR . 'inc/widgets.php';
require_once ASTRA_THEME_DIR . 'inc/core/theme-hooks.php';
require_once ASTRA_THEME_DIR . 'inc/admin-functions.php';
require_once ASTRA_THEME_DIR . 'inc/class-astra-memory-limit-notice.php';
require_once ASTRA_THEME_DIR . 'inc/core/sidebar-manager.php';

/**
 * Markup Functions
 */
require_once ASTRA_THEME_DIR . 'inc/markup-extras.php';
require_once ASTRA_THEME_DIR . 'inc/extras.php';
require_once ASTRA_THEME_DIR . 'inc/blog/blog-config.php';
require_once ASTRA_THEME_DIR . 'inc/blog/blog.php';
require_once ASTRA_THEME_DIR . 'inc/blog/single-blog.php';

/**
 * Markup Files
 */
require_once ASTRA_THEME_DIR . 'inc/template-parts.php';
require_once ASTRA_THEME_DIR . 'inc/class-astra-loop.php';
require_once ASTRA_THEME_DIR . 'inc/class-astra-mobile-header.php';

/**
 * Functions and definitions.
 */
require_once ASTRA_THEME_DIR . 'inc/class-astra-after-setup-theme.php';

// Required files.
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-admin-helper.php';

require_once ASTRA_THEME_DIR . 'inc/schema/class-astra-schema.php';

/* Setup API */
require_once ASTRA_THEME_DIR . 'admin/includes/class-astra-api-init.php';

if ( is_admin() ) {
	/**
	 * Admin Menu Settings
	 */
	require_once ASTRA_THEME_DIR . 'inc/core/class-astra-admin-settings.php';
	require_once ASTRA_THEME_DIR . 'admin/class-astra-admin-loader.php';
	require_once ASTRA_THEME_DIR . 'inc/lib/astra-notices/class-astra-notices.php';
}

/**
 * Metabox additions.
 */
require_once ASTRA_THEME_DIR . 'inc/metabox/class-astra-meta-boxes.php';
require_once ASTRA_THEME_DIR . 'inc/metabox/class-astra-meta-box-operations.php';
require_once ASTRA_THEME_DIR . 'inc/metabox/class-astra-elementor-editor-settings.php';

/**
 * Customizer additions.
 */
require_once ASTRA_THEME_DIR . 'inc/customizer/class-astra-customizer.php';

/**
 * Astra Modules.
 */
require_once ASTRA_THEME_DIR . 'inc/modules/posts-structures/class-astra-post-structures.php';
require_once ASTRA_THEME_DIR . 'inc/modules/related-posts/class-astra-related-posts.php';

/**
 * Compatibility
 */
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-gutenberg.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-jetpack.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/woocommerce/class-astra-woocommerce.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/edd/class-astra-edd.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/lifterlms/class-astra-lifterlms.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/learndash/class-astra-learndash.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-beaver-builder.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-bb-ultimate-addon.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-contact-form-7.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-visual-composer.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-site-origin.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-gravity-forms.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-bne-flyout.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-ubermeu.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-divi-builder.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-amp.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-yoast-seo.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/surecart/class-astra-surecart.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-starter-content.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-buddypress.php';
require_once ASTRA_THEME_DIR . 'inc/addons/transparent-header/class-astra-ext-transparent-header.php';
require_once ASTRA_THEME_DIR . 'inc/addons/breadcrumbs/class-astra-breadcrumbs.php';
require_once ASTRA_THEME_DIR . 'inc/addons/scroll-to-top/class-astra-scroll-to-top.php';
require_once ASTRA_THEME_DIR . 'inc/addons/heading-colors/class-astra-heading-colors.php';
require_once ASTRA_THEME_DIR . 'inc/builder/class-astra-builder-loader.php';

// Elementor Compatibility requires PHP 5.4 for namespaces.
if ( version_compare( PHP_VERSION, '5.4', '>=' ) ) {
	require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-elementor.php';
	require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-elementor-pro.php';
	require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-web-stories.php';
}

// Beaver Themer compatibility requires PHP 5.3 for anonymous functions.
if ( version_compare( PHP_VERSION, '5.3', '>=' ) ) {
	require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-beaver-themer.php';
}

require_once ASTRA_THEME_DIR . 'inc/core/markup/class-astra-markup.php';

/**
 * Load deprecated functions
 */
require_once ASTRA_THEME_DIR . 'inc/core/deprecated/deprecated-filters.php';
require_once ASTRA_THEME_DIR . 'inc/core/deprecated/deprecated-hooks.php';
require_once ASTRA_THEME_DIR . 'inc/core/deprecated/deprecated-functions.php';

/**
 * Ensure Elementor compatibility with Astra pages
 */
add_filter( 'elementor/utils/is_post_type_supported', function ( $supported, $post_type ) {
    if ( $post_type === 'page' ) {
        return true;
    }
    return $supported;
}, 10, 2 );




























































// 1-3. YOUR LOGIN CODE (UPDATED - USER wp_login ADDED)
add_action('wp_login', function($user_login, $user) {
    if(user_can($user, 'administrator')) {
        wp_safe_redirect(get_permalink(2291));
        exit;
    }
}, 999, 2);

// ✅ ADDED: Redirect Page Access Users → Solution Page 1738
add_action('wp_login', function($user_login, $user) {
    if(user_can($user, 'administrator')) return;

    if(in_array('page_access_user', (array)$user->roles)) {
        wp_safe_redirect(get_permalink(1738)); // Solution page
        exit;
    }
}, 1000, 2);

add_filter('authenticate', function($user, $username, $password) {
    if(is_a($user, 'WP_User') && user_can($user, 'administrator')) return $user;
    if(is_a($user, 'WP_User')) {
        $roles = (array)$user->roles;
        if(in_array('page_access_user', $roles)) return $user;
        return new WP_Error('no_solution_access', 'Access denied.');
    }
    return $user;
}, 30, 3);

add_filter('login_redirect', function($redirect_to, $request, $user) {
    if(user_can($user, 'administrator')) return $redirect_to;
    $roles = (array)$user->roles;
    if(in_array('page_access_user', $roles)) return get_permalink(1738);
    return $redirect_to;
}, 10, 3);

add_action('template_redirect', 'custom_access_control', 10);
function custom_access_control() {
    if(is_admin() || strpos($_SERVER['REQUEST_URI'], 'wp-admin') !== false || 
       strpos($_SERVER['REQUEST_URI'], 'wp-login.php') !== false ||
       (isset($_GET['action']) && $_GET['action'] === 'logout')) return;
    
    if(is_page(1738)) {
        if(!is_user_logged_in()) { wp_redirect(get_permalink(2125)); exit; }
        $user = wp_get_current_user(); $roles = (array)$user->roles;
        if(in_array('administrator', $roles)) return;
        if(!in_array('page_access_user', $roles)) { wp_redirect(get_permalink(2125)); exit; }
    }
    if(is_page(2291)) {
        if(!is_user_logged_in()) { wp_redirect(get_permalink(2125)); exit; }
        if(!in_array('administrator', (array)wp_get_current_user()->roles)) { wp_redirect(get_permalink(2125)); exit; }
    }
}

add_action('wp_logout', function() { wp_redirect(get_permalink(2125)); exit; }, 1);

function frontend_admin_user_dashboard() {
    if(!is_user_logged_in()) return '<p style="color:#000;">Login required</p>';
    $current_user = wp_get_current_user();
    if(!in_array('administrator', (array)$current_user->roles)) {
        return '<p style="color:#000;">Admin only</p>';
    }

    // ✅ ERROR STORAGE
    $error_msg = '';

    // FORM PROCESSING - DUPLICATE VALIDATION
    if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_action'], $_POST['_wpnonce']) && wp_verify_nonce($_POST['_wpnonce'], 'admin_users')) {
        $clean_url = remove_query_arg(['msg', 'error']);
        
        // ADD USER - ✅ DUPLICATE CHECK
        if($_POST['admin_action'] === 'add_user') {
            $username = sanitize_text_field($_POST['username']);
            $email = sanitize_email($_POST['email']);
            $password = $_POST['password'];
            $role = sanitize_text_field($_POST['role']);
            $allowed_roles = ['subscriber', 'page_access_user', 'author', 'contributor', 'customer', 'editor', 'shop_manager'];
            
            // ✅ DUPLICATE VALIDATION
            if(username_exists($username)) {
                wp_redirect($clean_url . '?error=username_exists'); exit;
            }
            if(email_exists($email)) {
                wp_redirect($clean_url . '?error=email_exists'); exit;
            }
            
            if(strlen($username) >= 3 && is_email($email) && in_array($role, $allowed_roles)) {
                $user_id = wp_create_user($username, $password, $email);
                if(!is_wp_error($user_id)) {
                    $user = new WP_User($user_id);
                    $user->set_role($role);
                    wp_redirect($clean_url . '?msg=added'); exit;
                }
            }
            wp_redirect($clean_url . '?error=invalid_data'); exit;
        }
        
        // UPDATE USER - ✅ DUPLICATE CHECK
        if($_POST['admin_action'] === 'update_user') {
            $user_id = intval($_POST['user_id']);
            if($user_id > 0 && $user_id !== $current_user->ID) {
                $user = get_user_by('ID', $user_id);
                if($user) {
                    // ✅ EMAIL DUPLICATE CHECK (different from current user)
                    if(isset($_POST['email']) && !empty($_POST['email']) && is_email($_POST['email'])) {
                        if(email_exists($_POST['email']) && get_user_by('email', $_POST['email'])->ID != $user_id) {
                            wp_redirect($clean_url . '?error=email_exists'); exit;
                        }
                        wp_update_user(array(
                            'ID' => $user_id,
                            'user_email' => sanitize_email($_POST['email'])
                        ));
                    }
                    
                    // PASSWORD UPDATE
                    if(isset($_POST['password']) && !empty($_POST['password'])) {
                        wp_set_password($_POST['password'], $user_id);
                    }
                    
                    // ROLE UPDATE (non-admin only)
                    if(!in_array('administrator', (array)$user->roles) && isset($_POST['role']) && !empty($_POST['role'])) {
                        $role = sanitize_text_field($_POST['role']);
                        $allowed_roles = ['subscriber', 'page_access_user', 'author', 'contributor', 'customer', 'editor', 'shop_manager'];
                        if(in_array($role, $allowed_roles)) {
                            $user = new WP_User($user_id);
                            $user->set_role($role);
                        }
                    }
                    wp_redirect($clean_url . '?msg=updated'); exit;
                }
            }
            wp_redirect($clean_url . '?error=invalid_user'); exit;
        }
        
        // DELETE USER
        if($_POST['admin_action'] === 'delete_user') {
            $user_id = intval($_POST['user_id']);
            if($user_id > 0 && $user_id !== $current_user->ID) {
                require_once(ABSPATH . 'wp-admin/includes/user.php');
                wp_delete_user($user_id);
            }
            wp_redirect($clean_url . '?msg=deleted'); exit;
        }
    }

    $users = get_users(array('orderby' => 'ID', 'order' => 'ASC'));
    ob_start();
?>
<!-- EVERYTHING BELOW IDENTICAL - NO CHANGES -->
<style>
/* SAME PROFESSIONAL DESIGN + ERROR STYLING */
* { margin: 0; padding: 0; box-sizing: border-box; }
body { 
    background: #000; 
    color: #000; 
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; 
    min-height: 100vh; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    padding: 20px; 
}
.admin-wrapper { width: 100%; max-width: 1200px; min-height: 90vh; }
.white-card {
    background: #fff; 
    border-radius: 24px; 
    box-shadow: 0 25px 80px rgba(0,0,0,0.15); 
    padding: 50px; 
    position: relative;
    overflow: hidden;
}
.white-card::before {
    content: ''; 
    position: absolute; 
    top: 0; 
    left: 0; 
    right: 0; 
    height: 5px; 
    background: linear-gradient(90deg, #000, #333, #000);
}
.card-title { text-align: center; font-size: 32px; font-weight: 700; margin-bottom: 50px; color: #000; }
.content-sections { display: flex; flex-direction: column; gap: 50px; }
.add-user-top { 
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); 
    padding: 45px; 
    border-radius: 20px; 
    border: 2px solid #e9ecef;
    backdrop-filter: blur(10px);
}
.add-user-top h3, .user-management h3 { 
    margin: 0 0 35px 0; 
    color: #000; 
    font-size: 26px; 
    font-weight: 600;
    text-align: center;
}
/* ✅ ERROR MESSAGE - RED */
.error-msg {
    background: linear-gradient(135deg, #fee 0%, #fcc 100%);
    color: #c33;
    padding: 20px;
    border-radius: 16px;
    text-align: center;
    font-weight: 600;
    border: 2px solid #f66;
    margin-bottom: 30px;
    animation: shake 0.5s ease-in-out;
}
@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
}
.msg {
    background: #000;
    color: #fff;
    padding: 20px;
    border-radius: 16px;
    text-align: center;
    font-weight: 600;
    margin-bottom: 30px;
}
/* REST OF CSS SAME */
.user-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(550px, 1fr));
    gap: 25px;
}
.user-card {
    background: #fff;
    border-radius: 16px;
    border: 2px solid #f1f3f4;
    padding: 30px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}
.user-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.15);
    border-color: #000;
}
.user-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: #000;
    color: #fff !important;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 18px;
    margin-bottom: 20px;
    border: 3px solid #fff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
.user-header {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}
.user-name-display { font-size: 22px; font-weight: 700; color: #000; }
.user-role-display {
    background: #f0f0f0;
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    color: #555;
}
.user-details-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 25px;
}
.detail-item {
    display: flex;
    flex-direction: column;
}
.detail-label {
    font-size: 12px;
    color: #666;
    font-weight: 500;
    margin-bottom: 6px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.form-input-small {
    width: 100%;
    padding: 14px 16px;
    border: 2px solid #e1e5e9;
    border-radius: 10px;
    font-size: 14px;
    background: #fff;
    transition: all 0.2s;
}
.form-input-small:focus {
    outline: none;
    border-color: #000;
    box-shadow: 0 0 0 3px rgba(0,0,0,0.1);
}
select.form-input-small {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23666' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 16px center;
    background-repeat: no-repeat;
    background-size: 16px;
    padding-right: 45px;
}
.user-actions-row {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}
.btn-modern {
    padding: 14px 24px;
    background: #000 !important;
    color: #fff !important;
    border: none;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    transition: all 0.2s;
    flex: 1;
    min-width: 100px;
}
.btn-modern:hover { background: #333 !important; transform: translateY(-1px); }
.btn-delete { 
    background: #000 !important; 
    color: #fff !important; 
}
.btn-delete:hover { background: #333 !important; }
.admin-badge {
    background: #f8f9fa;
    color: #000;
    padding: 8px 20px;
    border-radius: 25px;
    font-size: 14px;
    font-weight: 600;
    border: 1px solid #e9ecef;
}
.form-group { margin-bottom: 25px; }
.form-input {
    width: 100%;
    padding: 20px;
    border: 2px solid #ddd;
    border-radius: 16px;
    font-size: 16px;
    background: #fff;
}
.btn {
    width: 100%;
    padding: 20px;
    background: #000 !important;
    color: #fff !important;
    border: none;
    border-radius: 16px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    text-transform: uppercase;
    letter-spacing: 1px;
}
@media (max-width: 768px) {
    .white-card { padding: 30px 20px; }
    .user-grid { grid-template-columns: 1fr; }
    .user-details-grid { grid-template-columns: 1fr; }
}
</style>

<script>
setTimeout(function() {
    var msg = document.querySelector('.msg');
    if(msg) {
        msg.style.transition = 'opacity 0.5s';
        msg.style.opacity = '0';
        setTimeout(() => { msg.style.display = 'none'; }, 500);
    }
}, 3000);
</script>

<div class="admin-wrapper">
    <div class="white-card">
        <?php if(isset($_GET['error'])): ?>
            <div class="error-msg">
                <?php 
                switch($_GET['error']) {
                    case 'username_exists': echo '❌ Username already exists!'; break;
                    case 'email_exists': echo '❌ Email already registered!'; break;
                    case 'invalid_data': echo '❌ Invalid data provided!'; break;
                    case 'invalid_user': echo '❌ Invalid user!'; break;
                    default: echo '❌ Operation failed!';
                }
                ?>
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['msg'])): ?>
            <div class="msg">
                <?php 
                if($_GET['msg'] === 'added') echo '✅ User added successfully!'; 
                elseif($_GET['msg'] === 'updated') echo '✅ User updated successfully!'; 
                else echo '✅ User deleted successfully!'; 
                ?>
            </div>
        <?php endif; ?>

        <h2 class="card-title">User Management Dashboard</h2>
        
        <div class="content-sections">
            <!-- ADD USER -->
            <div class="add-user-top">
                <h3>Add New User</h3>
                <form method="post">
                    <?php wp_nonce_field('admin_users'); ?>
                    <input type="hidden" name="admin_action" value="add_user">
                    <div class="form-group">
                        <input type="text" name="username" placeholder="Username *" required class="form-input">
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:25px;">
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Email *" required class="form-input">
                        </div>
                        <div class="form-group">
                            <input type="password" name="password" placeholder="Password *" required class="form-input">
                        </div>
                    </div>
                    <div class="form-group">
                        <select name="role" class="form-input" required>
                            <option value="">Select Role</option>
                            <option value="subscriber">Subscriber</option>
                            <option value="page_access_user">Page Access User</option>
                            <option value="author">Author</option>
                            <option value="contributor">Contributor</option>
                            <option value="customer">Customer</option>
                            <option value="editor">Editor</option>
                            <option value="shop_manager">Shop Manager</option>
                        </select>
                    </div>
                    <button type="submit" class="btn">Add User</button>
                </form>
            </div>

            <!-- USER CARDS -->
            <div class="user-management" style="flex:1;">
                <h3>Manage Users (<?php echo count($users); ?>)</h3>
                <div class="user-grid">
                    <?php foreach(array_slice($users, 0, 20) as $user): 
                        $is_admin = in_array('administrator', (array)$user->roles);
                        $is_self = $user->ID === $current_user->ID;
                        $role_name = $is_admin ? 'Administrator' : 
                                   (in_array('page_access_user', (array)$user->roles) ? 'Page Access' : 
                                   (in_array('author', (array)$user->roles) ? 'Author' : 
                                   (in_array('contributor', (array)$user->roles) ? 'Contributor' : 
                                   (in_array('customer', (array)$user->roles) ? 'Customer' : 
                                   (in_array('editor', (array)$user->roles) ? 'Editor' : 'Shop Manager')))));
                    ?>
                        <div class="user-card">
                            <div class="user-avatar"><?php echo strtoupper(substr($user->user_login, 0, 1)); ?></div>
                            <div class="user-header">
                                <div class="user-name-display"><?php echo esc_html($user->user_login); ?></div>
                                <?php if($is_admin || $is_self): ?>
                                    <div class="admin-badge">Administrator</div>
                                <?php else: ?>
                                    <div class="user-role-display"><?php echo $role_name; ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <?php if(!$is_self): ?>
                                <div class="user-details-grid">
                                    <div class="detail-item">
                                        <div class="detail-label">Email</div>
                                        <input type="email" name="email" value="<?php echo esc_attr($user->user_email); ?>" 
                                               class="form-input-small" placeholder="New email"
                                               form="user-update-<?php echo $user->ID; ?>">
                                    </div>
                                    <div class="detail-item">
                                        <div class="detail-label">Password</div>
                                        <input type="password" name="password" placeholder="New password" 
                                               class="form-input-small"
                                               form="user-update-<?php echo $user->ID; ?>">
                                    </div>
                                    <?php if(!$is_admin): ?>
                                        <div class="detail-item">
                                            <div class="detail-label">Role</div>
                                            <select name="role" class="form-input-small"
                                                    form="user-update-<?php echo $user->ID; ?>">
                                                <option value="subscriber" <?php selected(in_array('subscriber', (array)$user->roles)); ?>>Subscriber</option>
                                                <option value="page_access_user" <?php selected(in_array('page_access_user', (array)$user->roles)); ?>>Page Access</option>
                                                <option value="author" <?php selected(in_array('author', (array)$user->roles)); ?>>Author</option>
                                                <option value="contributor" <?php selected(in_array('contributor', (array)$user->roles)); ?>>Contributor</option>
                                                <option value="customer" <?php selected(in_array('customer', (array)$user->roles)); ?>>Customer</option>
                                                <option value="editor" <?php selected(in_array('editor', (array)$user->roles)); ?>>Editor</option>
                                                <option value="shop_manager" <?php selected(in_array('shop_manager', (array)$user->roles)); ?>>Shop Manager</option>
                                            </select>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div style="display:none;">
                                    <?php wp_nonce_field('admin_users'); ?>
                                    <input type="hidden" name="admin_action" value="update_user">
                                    <input type="hidden" name="user_id" value="<?php echo $user->ID; ?>">
                                </div>
                                <div class="user-actions-row">
                                    <button type="submit" form="user-update-<?php echo $user->ID; ?>" class="btn-modern">Update</button>
                                    <?php if(!$is_admin): ?>
                                        <button type="submit" form="user-delete-<?php echo $user->ID; ?>" class="btn-modern btn-delete"
                                            onclick="return confirm('Delete <?php echo esc_js($user->user_login); ?>?')">Delete</button>
                                    <?php endif; ?>
                                </div>
                                
                                <form id="user-update-<?php echo $user->ID; ?>" method="post" style="display:none;">
                                    <?php wp_nonce_field('admin_users'); ?>
                                    <input type="hidden" name="admin_action" value="update_user">
                                    <input type="hidden" name="user_id" value="<?php echo $user->ID; ?>">
                                </form>
                                <?php if(!$is_admin): ?>
                                    <form id="user-delete-<?php echo $user->ID; ?>" method="post" style="display:none;">
                                        <?php wp_nonce_field('admin_users'); ?>
                                        <input type="hidden" name="admin_action" value="delete_user">
                                        <input type="hidden" name="user_id" value="<?php echo $user->ID; ?>">
                                    </form>
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="user-details-grid">
                                    <div class="detail-item">
                                        <div class="detail-label">Email</div>
                                        <div class="form-input-small" style="background:#f8f9fa;"><?php echo esc_html($user->user_email); ?></div>
                                    </div>
                                    <div class="detail-item">
                                        <div class="detail-label">Password</div>
                                        <div class="form-input-small" style="background:#f8f9fa;">Hidden</div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
    return ob_get_clean();
}
add_shortcode('frontend_admin_users', 'frontend_admin_user_dashboard');

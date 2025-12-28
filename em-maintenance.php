<?php
/**
 * Plugin Name: EM Maintenance
 * Plugin URI: https://github.com/iamthearsh/EM-Maintenance
 * Description: Beautiful maintenance mode and coming soon pages for WordPress. Multiple templates, countdown timer, and email subscription.
 * Version: 1.0.0
 * Author: Emrys
 * Author URI: https://github.com/iamthearsh
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: em-maintenance
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('EM_MAINTENANCE_VERSION', '1.0.0');
define('EM_MAINTENANCE_PATH', plugin_dir_path(__FILE__));
define('EM_MAINTENANCE_URL', plugin_dir_url(__FILE__));

/**
 * Main Plugin Class
 */
class EM_Maintenance {
    
    private static $instance = null;
    
    /**
     * Get singleton instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
        add_action('template_redirect', array($this, 'check_maintenance_mode'));
        add_action('wp_ajax_em_maintenance_subscribe', array($this, 'handle_subscription'));
        add_action('wp_ajax_nopriv_em_maintenance_subscribe', array($this, 'handle_subscription'));
        add_action('admin_bar_menu', array($this, 'admin_bar_indicator'), 100);
    }
    
    /**
     * Check if maintenance mode is active
     */
    public function check_maintenance_mode() {
        if (!get_option('em_maintenance_enabled', 0)) {
            return;
        }
        
        // Allow logged in admins to bypass
        if (current_user_can('manage_options')) {
            return;
        }
        
        // Allow specific IPs
        $allowed_ips = get_option('em_maintenance_allowed_ips', '');
        if (!empty($allowed_ips)) {
            $ips = array_map('trim', explode("\n", $allowed_ips));
            if (in_array($this->get_client_ip(), $ips)) {
                return;
            }
        }
        
        // Allow login page
        if ($GLOBALS['pagenow'] === 'wp-login.php') {
            return;
        }
        
        // Show maintenance page
        $this->display_maintenance_page();
        exit;
    }
    
    /**
     * Get client IP address
     */
    private function get_client_ip() {
        $ip_keys = array('HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'REMOTE_ADDR');
        foreach ($ip_keys as $key) {
            if (!empty($_SERVER[$key])) {
                $ip = explode(',', $_SERVER[$key]);
                return trim($ip[0]);
            }
        }
        return '0.0.0.0';
    }
    
    /**
     * Display the maintenance page
     */
    public function display_maintenance_page() {
        $template = get_option('em_maintenance_template', 'default');
        $title = get_option('em_maintenance_title', 'We\'ll Be Back Soon');
        $message = get_option('em_maintenance_message', 'We are currently performing scheduled maintenance. Please check back soon.');
        $countdown_date = get_option('em_maintenance_countdown', '');
        $bg_color = get_option('em_maintenance_bg_color', '#667eea');
        $bg_image = get_option('em_maintenance_bg_image', '');
        $text_color = get_option('em_maintenance_text_color', '#ffffff');
        $show_subscribe = get_option('em_maintenance_show_subscribe', 1);
        $social_links = get_option('em_maintenance_social', array());
        
        // Set proper HTTP header
        header('HTTP/1.1 503 Service Temporarily Unavailable');
        header('Status: 503 Service Temporarily Unavailable');
        header('Retry-After: 3600');
        
        // Load template
        include EM_MAINTENANCE_PATH . 'templates/' . $template . '.php';
    }
    
    /**
     * Handle email subscription
     */
    public function handle_subscription() {
        check_ajax_referer('em_maintenance_nonce', 'nonce');
        
        $email = sanitize_email($_POST['email']);
        
        if (!is_email($email)) {
            wp_send_json_error(array('message' => 'Please enter a valid email address.'));
        }
        
        $subscribers = get_option('em_maintenance_subscribers', array());
        
        if (in_array($email, $subscribers)) {
            wp_send_json_error(array('message' => 'You are already subscribed.'));
        }
        
        $subscribers[] = $email;
        update_option('em_maintenance_subscribers', $subscribers);
        
        wp_send_json_success(array('message' => 'Thank you for subscribing!'));
    }
    
    /**
     * Add admin bar indicator
     */
    public function admin_bar_indicator($admin_bar) {
        if (!current_user_can('manage_options') || !get_option('em_maintenance_enabled', 0)) {
            return;
        }
        
        $admin_bar->add_menu(array(
            'id' => 'em-maintenance-indicator',
            'title' => '<span style="background:#e74c3c;color:#fff;padding:2px 8px;border-radius:3px;">⚠ Maintenance Mode ON</span>',
            'href' => admin_url('options-general.php?page=em-maintenance'),
        ));
    }
    
    /**
     * Enqueue admin assets
     */
    public function enqueue_admin_assets($hook) {
        if ('settings_page_em-maintenance' !== $hook) {
            return;
        }
        
        wp_enqueue_media();
        
        wp_enqueue_style(
            'em-maintenance-admin',
            EM_MAINTENANCE_URL . 'assets/css/admin.css',
            array(),
            EM_MAINTENANCE_VERSION
        );
        
        wp_enqueue_script(
            'em-maintenance-admin',
            EM_MAINTENANCE_URL . 'assets/js/admin.js',
            array('jquery'),
            EM_MAINTENANCE_VERSION,
            true
        );
    }
    
    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_options_page(
            __('EM Maintenance Settings', 'em-maintenance'),
            __('EM Maintenance', 'em-maintenance'),
            'manage_options',
            'em-maintenance',
            array($this, 'render_settings_page')
        );
    }
    
    /**
     * Register plugin settings
     */
    public function register_settings() {
        register_setting('em_maintenance_settings', 'em_maintenance_enabled');
        register_setting('em_maintenance_settings', 'em_maintenance_template');
        register_setting('em_maintenance_settings', 'em_maintenance_title');
        register_setting('em_maintenance_settings', 'em_maintenance_message');
        register_setting('em_maintenance_settings', 'em_maintenance_countdown');
        register_setting('em_maintenance_settings', 'em_maintenance_bg_color');
        register_setting('em_maintenance_settings', 'em_maintenance_bg_image');
        register_setting('em_maintenance_settings', 'em_maintenance_text_color');
        register_setting('em_maintenance_settings', 'em_maintenance_show_subscribe');
        register_setting('em_maintenance_settings', 'em_maintenance_allowed_ips');
        register_setting('em_maintenance_settings', 'em_maintenance_social');
    }
    
    /**
     * Render settings page
     */
    public function render_settings_page() {
        if (!current_user_can('manage_options')) {
            return;
        }
        
        $subscribers = get_option('em_maintenance_subscribers', array());
        ?>
        <div class="wrap em-maintenance-settings">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            
            <form action="options.php" method="post">
                <?php settings_fields('em_maintenance_settings'); ?>
                
                <div class="em-settings-section">
                    <h2>🔧 General Settings</h2>
                    <table class="form-table">
                        <tr>
                            <th><label for="em_maintenance_enabled">Enable Maintenance Mode</label></th>
                            <td>
                                <label class="em-toggle">
                                    <input type="checkbox" id="em_maintenance_enabled" name="em_maintenance_enabled" value="1" <?php checked(1, get_option('em_maintenance_enabled', 0)); ?>>
                                    <span class="em-toggle-slider"></span>
                                </label>
                                <p class="description">When enabled, visitors will see the maintenance page.</p>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="em_maintenance_template">Template</label></th>
                            <td>
                                <select id="em_maintenance_template" name="em_maintenance_template">
                                    <option value="default" <?php selected('default', get_option('em_maintenance_template', 'default')); ?>>Default (Gradient)</option>
                                    <option value="minimal" <?php selected('minimal', get_option('em_maintenance_template')); ?>>Minimal</option>
                                    <option value="countdown" <?php selected('countdown', get_option('em_maintenance_template')); ?>>Countdown Focus</option>
                                </select>
                            </td>
                        </tr>
                    </table>
                </div>
                
                <div class="em-settings-section">
                    <h2>📝 Content</h2>
                    <table class="form-table">
                        <tr>
                            <th><label for="em_maintenance_title">Title</label></th>
                            <td>
                                <input type="text" id="em_maintenance_title" name="em_maintenance_title" value="<?php echo esc_attr(get_option('em_maintenance_title', 'We\'ll Be Back Soon')); ?>" class="regular-text">
                            </td>
                        </tr>
                        <tr>
                            <th><label for="em_maintenance_message">Message</label></th>
                            <td>
                                <textarea id="em_maintenance_message" name="em_maintenance_message" rows="4" class="large-text"><?php echo esc_textarea(get_option('em_maintenance_message', 'We are currently performing scheduled maintenance. Please check back soon.')); ?></textarea>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="em_maintenance_countdown">Countdown Date</label></th>
                            <td>
                                <input type="datetime-local" id="em_maintenance_countdown" name="em_maintenance_countdown" value="<?php echo esc_attr(get_option('em_maintenance_countdown', '')); ?>">
                                <p class="description">Leave empty to hide the countdown timer.</p>
                            </td>
                        </tr>
                    </table>
                </div>
                
                <div class="em-settings-section">
                    <h2>🎨 Design</h2>
                    <table class="form-table">
                        <tr>
                            <th><label for="em_maintenance_bg_color">Background Color</label></th>
                            <td>
                                <input type="color" id="em_maintenance_bg_color" name="em_maintenance_bg_color" value="<?php echo esc_attr(get_option('em_maintenance_bg_color', '#667eea')); ?>">
                            </td>
                        </tr>
                        <tr>
                            <th><label for="em_maintenance_text_color">Text Color</label></th>
                            <td>
                                <input type="color" id="em_maintenance_text_color" name="em_maintenance_text_color" value="<?php echo esc_attr(get_option('em_maintenance_text_color', '#ffffff')); ?>">
                            </td>
                        </tr>
                        <tr>
                            <th><label>Background Image</label></th>
                            <td>
                                <input type="hidden" id="em_maintenance_bg_image" name="em_maintenance_bg_image" value="<?php echo esc_attr(get_option('em_maintenance_bg_image', '')); ?>">
                                <button type="button" class="button" id="em-upload-bg">Upload Image</button>
                                <button type="button" class="button" id="em-remove-bg">Remove</button>
                                <div id="em-bg-preview" style="margin-top:10px;">
                                    <?php if ($img = get_option('em_maintenance_bg_image')): ?>
                                        <img src="<?php echo esc_url($img); ?>" style="max-width:200px;">
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
                
                <div class="em-settings-section">
                    <h2>📧 Subscription</h2>
                    <table class="form-table">
                        <tr>
                            <th><label for="em_maintenance_show_subscribe">Show Subscribe Form</label></th>
                            <td>
                                <input type="checkbox" id="em_maintenance_show_subscribe" name="em_maintenance_show_subscribe" value="1" <?php checked(1, get_option('em_maintenance_show_subscribe', 1)); ?>>
                            </td>
                        </tr>
                        <tr>
                            <th>Subscribers (<?php echo count($subscribers); ?>)</th>
                            <td>
                                <?php if (!empty($subscribers)): ?>
                                    <textarea readonly class="large-text" rows="3"><?php echo esc_textarea(implode("\n", $subscribers)); ?></textarea>
                                <?php else: ?>
                                    <p class="description">No subscribers yet.</p>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>
                </div>
                
                <div class="em-settings-section">
                    <h2>🔐 Access Control</h2>
                    <table class="form-table">
                        <tr>
                            <th><label for="em_maintenance_allowed_ips">Allowed IP Addresses</label></th>
                            <td>
                                <textarea id="em_maintenance_allowed_ips" name="em_maintenance_allowed_ips" rows="3" class="regular-text" placeholder="One IP per line"><?php echo esc_textarea(get_option('em_maintenance_allowed_ips', '')); ?></textarea>
                                <p class="description">Your IP: <?php echo esc_html($this->get_client_ip()); ?></p>
                            </td>
                        </tr>
                    </table>
                </div>
                
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
}

// Initialize plugin
function em_maintenance_init() {
    EM_Maintenance::get_instance();
}
add_action('plugins_loaded', 'em_maintenance_init');

// Activation hook
function em_maintenance_activate() {
    add_option('em_maintenance_enabled', 0);
    add_option('em_maintenance_template', 'default');
    add_option('em_maintenance_title', 'We\'ll Be Back Soon');
    add_option('em_maintenance_message', 'We are currently performing scheduled maintenance. Please check back soon.');
    add_option('em_maintenance_bg_color', '#667eea');
    add_option('em_maintenance_text_color', '#ffffff');
    add_option('em_maintenance_show_subscribe', 1);
}
register_activation_hook(__FILE__, 'em_maintenance_activate');

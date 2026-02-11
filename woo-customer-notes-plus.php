<?php
/**
 * Plugin Name: Woo Customer Notes+
 * Plugin URI: https://justwpthings.com/
 * Description: Customer note notification center for WooCommerce orders with a clean, responsive modal UI.
 * Version: 1.2.0
 * Author: Just WP Things
 * Author URI: https://justwpthings.com/
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: woo-customer-notes-plus
 */

if (!defined('ABSPATH')) exit;

define('WCNP_VERSION', '1.2.0');
define('WCNP_PATH', plugin_dir_path(__FILE__));
define('WCNP_URL', plugin_dir_url(__FILE__));

class WooCustomerNotesPlus {
    public function __construct() {
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
        add_action('admin_menu', [$this, 'add_settings_page']);
        add_action('admin_init', [$this, 'register_settings']);
        add_filter('plugin_action_links_' . plugin_basename(__FILE__), [$this, 'add_settings_link']);
        
        require_once WCNP_PATH . 'includes/class-shortcode.php';
        new WCNP_Shortcode();

        add_action('wp_ajax_wcnp_mark_as_read', [$this, 'mark_as_read']);
    }

    public function enqueue_assets() {
        wp_enqueue_style('wcnp-style', WCNP_URL . 'assets/style.css', [], WCNP_VERSION);
        wp_enqueue_script('wcnp-script', WCNP_URL . 'assets/script.js', ['jquery'], WCNP_VERSION, true);
        
        $primary = sanitize_hex_color(get_option('wcnp_primary_color', '#007aff'));
        if (!$primary) {
            $primary = '#007aff';
        }
        $glass_v = $this->sanitize_glass_opacity(get_option('wcnp_glass_opacity', '0.7'));
        $admin_name = sanitize_text_field(get_option('wcnp_admin_display_name', 'Store Admin'));
        if ($admin_name === '') {
            $admin_name = 'Store Admin';
        }
        
        $custom_css = "
            :root { 
                --wcnp-primary: {$primary}; 
                --wcnp-glass-bg: rgba(255, 255, 255, {$glass_v});
            }";
        wp_add_inline_style('wcnp-style', $custom_css);

        wp_localize_script('wcnp-script', 'wcnp_ajax', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('wcnp_nonce'),
            'admin_name' => $admin_name // Pass admin name to JS
        ]);
    }

    public function add_settings_link($links) {
        $settings_link = '<a href="options-general.php?page=wcnp-settings">Settings</a>';
        array_unshift($links, $settings_link);
        return $links;
    }

    public function add_settings_page() {
        add_options_page(
            'Woo Customer Notes+', 
            'Woo Customer Notes+', 
            'manage_options', 
            'wcnp-settings', 
            [$this, 'settings_html']
        );
    }

    public function register_settings() {
        register_setting('wcnp_settings_group', 'wcnp_primary_color', [
            'sanitize_callback' => [$this, 'sanitize_primary_color'],
        ]);
        register_setting('wcnp_settings_group', 'wcnp_glass_opacity', [
            'sanitize_callback' => [$this, 'sanitize_glass_opacity'],
        ]);
        register_setting('wcnp_settings_group', 'wcnp_admin_display_name', [
            'sanitize_callback' => [$this, 'sanitize_admin_display_name'],
        ]);
    }

    public function sanitize_primary_color($value) {
        $color = sanitize_hex_color($value);
        return $color ? $color : '#007aff';
    }

    public function sanitize_glass_opacity($value) {
        $opacity = (float) $value;
        if ($opacity < 0.1) {
            $opacity = 0.1;
        } elseif ($opacity > 0.9) {
            $opacity = 0.9;
        }
        return sprintf('%.1f', $opacity);
    }

    public function sanitize_admin_display_name($value) {
        $name = sanitize_text_field($value);
        return $name !== '' ? $name : 'Store Admin';
    }

    public function settings_html() {
        ?>
        <div class="wrap wcnp-admin-wrap">
            <h1>Woo Customer Notes+ <small>v<?php echo esc_html(WCNP_VERSION); ?></small></h1>
            <p>Use the shortcode <code>[woo_customer_notes]</code> to display the notification center.</p>
            <form method="post" action="options.php" style="background: #fff; padding: 20px; border-radius: 8px; max-width: 600px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                <?php settings_fields('wcnp_settings_group'); ?>
                <table class="form-table">
                    <tr>
                        <th scope="row">Brand Primary Color</th>
                        <td><input type="color" name="wcnp_primary_color" value="<?php echo esc_attr(get_option('wcnp_primary_color', '#007aff')); ?>"></td>
                    </tr>
                    <tr>
                        <th scope="row">Glass Transparency (0.1 - 0.9)</th>
                        <td><input type="number" step="0.1" min="0.1" max="0.9" name="wcnp_glass_opacity" value="<?php echo esc_attr(get_option('wcnp_glass_opacity', '0.7')); ?>"></td>
                    </tr>
                    <tr>
                        <th scope="row">Store Admin Display Name</th>
                        <td><input type="text" name="wcnp_admin_display_name" value="<?php echo esc_attr(get_option('wcnp_admin_display_name', 'Store Admin')); ?>" placeholder="e.g., Your Store Name"></td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
            <p style="margin-top: 20px; color: #777;">If you find this plugin useful, please consider <a href="https://justwpthings.com/donate/" target="_blank" rel="noopener noreferrer">making a donation</a> to support further development and help make the plugin more sustainable. Created by <a href="https://justwpthings.com" target="_blank" rel="noopener noreferrer">JustWPThings</a>.</p>
        </div>
        <?php
    }

    public function mark_as_read() {
        check_ajax_referer('wcnp_nonce', 'nonce');
        if (!is_user_logged_in()) {
            wp_send_json_error(['message' => 'Unauthorized'], 403);
        }

        $note_id = isset($_POST['note_id']) ? absint(wp_unslash($_POST['note_id'])) : 0;
        $user_id = get_current_user_id();
        if ($user_id && $note_id) {
            $read_notes = get_user_meta($user_id, '_wcnp_read_notes', true);
            if (!is_array($read_notes)) {
                $read_notes = [];
            }
            if (!in_array($note_id, $read_notes, true)) {
                $read_notes[] = $note_id;
                update_user_meta($user_id, '_wcnp_read_notes', $read_notes);
            }
        }
        wp_send_json_success();
    }
}
new WooCustomerNotesPlus();

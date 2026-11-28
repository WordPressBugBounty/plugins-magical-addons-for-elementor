<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Magical Addons Admin Page
 *
 * Handles the main WordPress admin menu and enqueues the React admin application.
 *
 * @package Magical_Addons_For_Elementor
 */
if (!class_exists('Magical_Addons_Admin_Page')) :
    class Magical_Addons_Admin_Page
    {
        public function __construct()
        {
            add_action('admin_menu', array($this, 'admin_menu'));
            add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
        }

        public function admin_menu()
        {
            add_menu_page(
                esc_html__('Magical Addons', 'magical-addons-for-elementor'),
                esc_html__('Magical Addons', 'magical-addons-for-elementor'),
                'manage_options',
                'magical-addons',
                array($this, 'plugin_page'),
                esc_url(MAGICAL_ADDON_URL . 'assets/img/mg-icons.png'),
                60
            );
        }

        /**
         * Enqueue React admin assets
         *
         * @param string $hook The current admin page hook.
         */
        public function enqueue_admin_assets($hook)
        {
            // Only load on our admin page
            if ('toplevel_page_magical-addons' !== $hook) {
                return;
            }

            $asset_file = MAGICAL_ADDON_PATH . 'assets/admin-react/build/index.asset.php';

            // Check if React build exists
            if (!file_exists($asset_file)) {
                return;
            }

            $asset     = require $asset_file;
            $build_url = MAGICAL_ADDON_URL . 'assets/admin-react/build/';

            // Enqueue React app styles
            wp_enqueue_style(
                'magical-addons-admin-react',
                $build_url . 'index.css',
                array('wp-components'),
                $asset['version']
            );

            // Enqueue React app script
            wp_enqueue_script(
                'magical-addons-admin-react',
                $build_url . 'index.js',
                $asset['dependencies'],
                $asset['version'],
                true
            );

            // Get all editable roles for Role Manager
            $editable_roles = get_editable_roles();
            $roles          = array();
            foreach ($editable_roles as $role_slug => $role_info) {
                if ($role_slug !== 'administrator') {
                    $roles[$role_slug] = $role_info['name'];
                }
            }

            // Localize script with data needed by React app
            wp_localize_script(
                'magical-addons-admin-react',
                'magicalAddonsData',
                array(
                    'restUrl'          => esc_url_raw(rest_url('magical-addons/v1/')),
                    'nonce'            => wp_create_nonce('wp_rest'),
                    'isPro'            => (bool) class_exists('magicalAddonsProMain'),
                    'roleCapabilities' => apply_filters('magical_addons_role_manager_capabilities_ui', array()),
                    'version'          => defined('MAGICAL_ADDON_VERSION') ? MAGICAL_ADDON_VERSION : '1.0.0',
                    'roles'            => $roles,
                    'adminUrl'         => admin_url(),
                    'pluginUrl'        => MAGICAL_ADDON_URL,
                    'proUrl'           => 'https://wpthemespace.com/product/magical-addons-pro/',
                    'docsUrl'          => 'https://magic.wpcolors.net/',
                    'supportUrl'       => 'https://wordpress.org/support/plugin/magical-addons-for-elementor/',
                )
            );

            // Set script translations
            wp_set_script_translations(
                'magical-addons-admin-react',
                'magical-addons-for-elementor',
                MAGICAL_ADDON_PATH . 'languages'
            );
        }

        /**
         * Render React admin page
         */
        public function plugin_page()
        {
            $asset_file = MAGICAL_ADDON_PATH . 'assets/admin-react/build/index.asset.php';

            if (!file_exists($asset_file)) {
                echo '<div class="wrap"><p>' . esc_html__('Admin assets build file not found.', 'magical-addons-for-elementor') . '</p></div>';
                return;
            }

            $is_pro     = class_exists('magicalAddonsProMain');
            $wrap_class = $is_pro ? 'mghas-pro' : 'mghas-onlyfree';

            echo '<div id="magical-addons-root" class="magical-admin-wrap ' . esc_attr($wrap_class) . '"></div>';
        }
    }
endif;

new Magical_Addons_Admin_Page();

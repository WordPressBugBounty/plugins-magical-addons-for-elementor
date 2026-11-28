<?php
if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

/**
 * Magical addons style and scripts 
 */
class Magical_Addons_Enqueue_File
{

	function __construct()
	{
		add_action('elementor/frontend/after_enqueue_styles', [$this, 'frontend_widget_styles']);
		add_action("elementor/frontend/after_enqueue_scripts", [$this, 'frontend_assets_scripts']);
		add_action('admin_enqueue_scripts', [$this, 'mgaddons_admin_scripts']);
		// Edit and preview enqueue
		add_action('elementor/preview/enqueue_styles', [$this, 'enqueue_preview_styles']);
	}

	/*
	plugin css
	*/
	function frontend_widget_styles()
	{
		wp_enqueue_style('magical-addons-bootstrap', MAGICAL_ADDON_URL . 'assets/css/bootstrap.min.css', array(), '5.1.3', 'all');

		//lightbox style
		wp_enqueue_style('magical-addons-venobox',  MAGICAL_ADDON_URL . 'assets/css/venobox.min.css', array(), '1.8.9', 'all');

		//main style
		wp_enqueue_style('mg-style',  MAGICAL_ADDON_URL . 'assets/css/mg-style.css', array(), MAGICAL_ADDON_VERSION, 'all');
	}

	/*
	plugin js
	*/
	function frontend_assets_scripts()
	{
		wp_enqueue_script("magical-addons-bootstrap", MAGICAL_ADDON_URL . 'assets/js/bootstrap.min.js', array('jquery'), '5.1.3', true);


		// Vinobox lightbox js
		wp_enqueue_script("magical-addons-venobox", MAGICAL_ADDON_URL . 'assets/js/venobox.min.js', array(), '1.8.9', true);
		wp_enqueue_script("magical-addons-venobox-active", MAGICAL_ADDON_URL . 'assets/js/venobox-active.js', array('jquery', 'magical-addons-venobox'), MAGICAL_ADDON_VERSION, true);
	}

	public function mgaddons_admin_scripts()
	{
		global $pagenow;

		if (in_array($pagenow, array('admin.php'))) {
			wp_enqueue_style('mgaddons-admin-style',  MAGICAL_ADDON_URL . 'assets/css/mg-admin.css', array(), MAGICAL_ADDON_VERSION, 'all');
		}
	}

	/**
	 * Enqueue stylesheets only for preview window
	 * editing mode basically.
	 *
	 * @return void
	 */
	public static function enqueue_preview_styles()
	{

		if (magical_addons_is_wpforms_activated() && defined('WPFORMS_PLUGIN_SLUG')) {
			wp_enqueue_style(
				'magical-addons-wpform',
				plugins_url('/' . WPFORMS_PLUGIN_SLUG . '/assets/css/wpforms-full.css', WPFORMS_PLUGIN_SLUG),
				null,
				MAGICAL_ADDON_VERSION
			);
		}
	}
}

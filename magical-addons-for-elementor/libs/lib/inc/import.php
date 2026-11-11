<?php

namespace Elementor\TemplateLibrary;

if (!defined('ABSPATH')) {
	exit;
}

if (did_action('elementor/loaded')) {
	class Magcial_Addon_Import_Library extends Source_Base
	{
		public function __construct()
		{
			parent::__construct();
			add_action('wp_ajax_magical_addon_import_template', array($this, 'xl_tab_import_data'));
		}

		public function get_id() {}

		public function get_title() {}

		public function register_data() {}

		public function get_items($args = []) {}

		public function get_item($template_id) {}

		public function get_data(array $args) {}

		public function delete_template($template_id) {}

		public function save_item($template_data) {}

		public function update_item($new_data) {}

		public function export_template($template_id) {}

		public function xl_tab_import_data()
		{
			if (!isset($_POST['nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'mg_nonce') || !current_user_can('edit_posts')) {
				wp_send_json_error(array('error' => __('Invalid nonce or insufficient permissions. You are not allowed to perform this action.', 'magical-addons-for-elementor')), 403);
				wp_die();
			}

			$id = isset($_POST['id']) ? sanitize_text_field(wp_unslash($_POST['id'])) : '';
			if ('' === $id) {
				wp_send_json_error(array('message' => __('Invalid template ID.', 'magical-addons-for-elementor')), 400);
				wp_die();
			}

			$remote = trailingslashit(\Magcial_Addon_Cloud_Library::$plugin_data['remote_site']);
			$end_point = \Magcial_Addon_Cloud_Library::$plugin_data['mgaddon_import_data'];

			$url = esc_url_raw($remote . 'wp-json/mg/v1/' . $end_point . '/?id=' . rawurlencode($id));
			$response = wp_safe_remote_get($url, ['timeout' => 120]);

			if (is_wp_error($response) || 200 !== wp_remote_retrieve_response_code($response)) {
				wp_send_json_error(array('message' => __('Failed to fetch data', 'magical-addons-for-elementor')), 502);
				wp_die();
			}

			$data = json_decode(wp_remote_retrieve_body($response), true);

			if (!is_array($data) || !isset($data['content']) || !is_array($data['content']) || empty($data['content'])) {
				wp_send_json_error(array('message' => __('Invalid data received', 'magical-addons-for-elementor')), 400);
				wp_die();
			}

			$content = $data['content'];
			$content = $this->process_export_import_content($content, 'on_import');
			$content = $this->replace_elements_ids($content);

			// Add flag to trigger Elementor's dirty state for publish button
			if (is_array($content) && isset($content[0]) && is_array($content[0])) {
				$content[0]['isDirty'] = true;
			}

			echo wp_json_encode($content);
			wp_die();
		}
	}

	new Magcial_Addon_Import_Library();
}

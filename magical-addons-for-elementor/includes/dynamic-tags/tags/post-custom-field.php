<?php
namespace MagicalAddons\DynamicTags;

use Elementor\Core\DynamicTags\Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Class Post_Custom_Field_Tag
 * 
 * Fetches any post meta / ACF field for the current post.
 */
class Post_Custom_Field_Tag extends Tag {

	public function get_name() {
		return 'mg-post-custom-field';
	}

	public function get_title() {
		return esc_html__('Post Custom Field / ACF (Magical)', 'magical-addons-for-elementor');
	}

	public function get_group() {
		return 'magical-meta-tags';
	}

	public function get_categories() {
		return [
			TagsModule::TEXT_CATEGORY,
			TagsModule::URL_CATEGORY,
			TagsModule::POST_META_CATEGORY,
			TagsModule::NUMBER_CATEGORY,
		];
	}

	protected function register_controls() {
		$this->add_control(
			'custom_key',
			[
				'label'       => esc_html__('Custom Key / Meta Key', 'magical-addons-for-elementor'),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'placeholder' => 'my_custom_meta_key',
				'label_block' => true,
				'description' => esc_html__('Enter the custom field (meta key) name, such as an ACF field name or WordPress post meta key.', 'magical-addons-for-elementor'),
			]
		);
	}

	public function render() {
		$key = trim(sanitize_text_field((string) $this->get_settings('custom_key')));
		if ('' === $key) {
			return;
		}

		// Block protected WordPress/Elementor internal meta keys (e.g., _elementor_data, _wp_*)
		if (0 === strpos($key, '_') || is_protected_meta($key, 'post')) {
			return;
		}

		$post_id = get_the_ID();
		if (!$post_id) {
			return;
		}

		$value = '';

		// If ACF is active, check get_field first for formatted values
		if (function_exists('get_field')) {
			$acf_value = get_field($key, $post_id);
			if (null !== $acf_value && false !== $acf_value && '' !== $acf_value && [] !== $acf_value) {
				$value = $this->format_meta_value($acf_value);
			}
		}

		// Fallback to standard get_post_meta preserving original key case
		if ('' === $value) {
			$meta_val = get_post_meta($post_id, $key, true);
			if (null !== $meta_val && false !== $meta_val && '' !== $meta_val && [] !== $meta_val) {
				$value = $this->format_meta_value($meta_val);
			}
		}

		if ('' !== $value) {
			echo wp_kses_post($value);
		}
	}

	/**
	 * Safely format scalar, array, or WordPress object meta values to a display string.
	 *
	 * @param mixed $raw Raw meta/ACF value.
	 * @return string
	 */
	private function format_meta_value($raw) {
		if (null === $raw || false === $raw || '' === $raw) {
			return '';
		}

		if (is_scalar($raw)) {
			return (string) $raw;
		}

		if (is_array($raw)) {
			if (isset($raw['url']) && is_scalar($raw['url'])) {
				return (string) $raw['url'];
			}
			if (isset($raw['label']) && is_scalar($raw['label'])) {
				return (string) $raw['label'];
			}

			$parts = [];
			foreach ($raw as $item) {
				$formatted = $this->format_meta_value($item);
				if ('' !== $formatted) {
					$parts[] = $formatted;
				}
			}

			return implode(', ', $parts);
		}

		if (is_object($raw)) {
			if ($raw instanceof \WP_Post) {
				return (string) $raw->post_title;
			}
			if ($raw instanceof \WP_Term) {
				return (string) $raw->name;
			}
			if ($raw instanceof \WP_User) {
				return (string) $raw->display_name;
			}
			if (method_exists($raw, '__toString')) {
				return (string) $raw;
			}
			return '';
		}

		return '';
	}
}

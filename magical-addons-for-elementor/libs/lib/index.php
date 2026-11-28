<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly

if (!class_exists('Magical_Addons_Cloud_Library')) {

	class Magical_Addons_Cloud_Library
	{

		private static $_instance = null;
		static $plugin_data = null;
		static public function init()
		{

			if (is_null(self::$_instance)) {
				self::$_instance = new self();
				self::$_instance->include_files();
			}
			return self::$_instance;
		}

		private function __construct()
		{

			self::$plugin_data = array(
				'root_file' =>  __FILE__,
				'pro-link' => 'https://magic.wpcolors.net/pricing-plan/#mgpricing',
				'remote_site' => 'https://magic.wpcolors.net/',
				'remote_page_site' => 'https://magic.wpcolors.net/',
				'widget' => 'mg-items',
				'mgaddon_import_data' => 'mg-widget'
			);

			add_action('elementor/editor/before_enqueue_scripts', array($this, 'editor_script'));
			add_action('wp_ajax_magical_addons_library_fetch', array($this, 'ajax_data'));
			add_action('wp_ajax_magical_addons_library_reload', array($this, 'reload_library'));
		}

		public function __clone()
		{

			_doing_it_wrong(__FUNCTION__, esc_html__('Cheatin&#8217; huh?', 'magical-addons-for-elementor'), '1.0.0');
		}

		public function __wakeup()
		{

			_doing_it_wrong(__FUNCTION__, esc_html__('Cheatin&#8217; huh?', 'magical-addons-for-elementor'), '1.0.0');
		}

		public function include_files()
		{

			require_once __DIR__ . '/inc/import.php';
		}

		public function editor_script()
		{

			wp_enqueue_script('mg-elibrary',  plugins_url('/assets/js/elementor-manage-library.js', __FILE__), ['jquery'], MAGICAL_ADDON_VERSION, true);
			wp_localize_script('mg-elibrary', 'magicalAddonsLibParams', [
				'site' => site_url(),
				'nonce' => wp_create_nonce('magical_addons_lib_nonce'),
			]);
			wp_enqueue_script('masonry');
			wp_enqueue_style('magical-addons-lib', plugins_url('/assets/css/style.css', __FILE__), array(), MAGICAL_ADDON_VERSION);
		}

		function reload_library()
		{
			// Verify nonce and capability for security
			$nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
			if (!wp_verify_nonce($nonce, 'magical_addons_lib_nonce') || !current_user_can('edit_posts')) {
				wp_die( esc_html__( 'Security check failed', 'magical-addons-for-elementor' ) );
			}
			delete_option('mgaddon_ready_items');
			wp_send_json_success();
		}

		function choose_option_table($table_name)
		{

			if ($table_name == 'element') {
				$out = 'widget';
			} elseif ($table_name == 'section') {
				$out = 'section';
			} elseif ($table_name == 'header-footer') {
				$out = 'header_footer';
			} elseif ($table_name == 'theme-builder') {
				$out = 'themebuilder';
			} else {
				$out = 'pages';
			}
			return $out;
		}

		function ajax_data()
		{
			// Verify nonce and capability for security
			$nonce = isset($_POST['nonce']) ? sanitize_text_field(wp_unslash($_POST['nonce'])) : '';
			if (!wp_verify_nonce($nonce, 'magical_addons_lib_nonce') || !current_user_can('edit_posts')) {
				wp_die( esc_html__( 'Security check failed', 'magical-addons-for-elementor' ) );
			}

			$post_type = isset($_POST['data']['type']) ? sanitize_text_field(wp_unslash($_POST['data']['type'])) : '';
			$option_type = $this->choose_option_table($post_type);
			$nav = '';
			$data = get_option('mgaddon_ready_items');
			$products = array();

			if (is_array($data) && isset($data[$option_type]) && is_array($data[$option_type])) {
				$products = $data[$option_type];
			} else {
				$remote_url = trailingslashit(self::$plugin_data['remote_site']) . 'wp-json/mg/v1/' . self::$plugin_data['widget'] . '/';
				$response = wp_safe_remote_get($remote_url);
				if (!is_wp_error($response) && 200 === wp_remote_retrieve_response_code($response)) {
					$direct_data = json_decode(wp_remote_retrieve_body($response), true);
					if (is_array($direct_data) && isset($direct_data[$option_type]) && is_array($direct_data[$option_type])) {
						$products = $direct_data[$option_type];
						update_option('mgaddon_ready_items', $direct_data, false);
					}
				}
			}

			if (is_array($products)) {

				$category = isset($_POST['data']['category']) ? sanitize_text_field(wp_unslash($_POST['data']['category'])) : '';
				$page_number = isset($_POST['data']['page']) ? absint(wp_unslash($_POST['data']['page'])) : 1;
				$current_page = max(1, $page_number);
				$search = isset($_POST['data']['search']) ? sanitize_text_field(wp_unslash($_POST['data']['search'])) : '';
				$limit = 30;
				$offset = ($current_page * $limit) - $limit;

				if ('' !== $search) {
					$filtered_products = array();
					foreach ($products as $product) {
						if (isset($product['name']) && false !== stripos($product['name'], $search)) {
							$filtered_products[] = $product;
						}
					}

					$products = $filtered_products;
				}

				$paged_products = array_slice($products, $offset, $limit);
				$total_products = count($products);
				$total_pages = is_float($total_products / $limit) ? intval($total_products / $limit) + 1 : $total_products / $limit;

				//echo '<div class="filter-wrap"><a data-cat="" href="#">All</a>'.$nav.'</div>';
				echo '<div class="item-inner">';
				echo '<div class="item-wrap">';
				if (count($paged_products)) {
					foreach ($paged_products as $product) {
						$pro = $product['pro'] ? '<span class="pro">pro</span>' : '';
						$parent_site = substr($product['thumb'], 0, strpos($product['thumb'], 'wp-content'));
						if ($product['pro'] && !class_exists('magicalAddonsProMain')) {

							$btn = '<a target="_blank" href="' . esc_url(self::$plugin_data['pro-link']) . '" class="buy-tmpl"><i class="eicon-external-link-square"></i> ' . esc_html__('Buy pro', 'magical-addons-for-elementor') . '</a>';
						} else {
							$btn = '<a href="#" data-parentsite="' . esc_attr($parent_site) . '" data-id="' . esc_attr($product['id']) . '" class="insert-tmpl"><i class="eicon-file-download"></i> ' . esc_html__('Insert', 'magical-addons-for-elementor') . '</a>';
						}


?>
						<div class="item">
							<div class="product">
								<div data-preview='<?php echo esc_attr($product['preview']); ?>' class='lib-img-wrap'>
									<?php echo wp_kses_post($pro); ?>
									<img src="<?php echo esc_url($product['thumb']); ?>">
									<i class="eicon-zoom-in-bold"></i>
								</div>
								<div class='lib-footer'>
									<p class="lib-name"><?php echo esc_html($product['name']); ?></p>
									<?php echo wp_kses_post($btn); ?>
								</div>

							</div>
						</div>

						<?php }
					if ($total_pages > 1) {
						echo '</div><div class="pagination-wrap"><ul>';
						for ($page_number = 1; $page_number <= $total_pages; $page_number++) { ?>
							<li class="page-item <?php echo $current_page == $page_number ? 'active' : ''; ?>"><a class="page-link" href="#" data-page-number="<?php echo esc_attr($page_number); ?>"><?php echo esc_html($page_number); ?></a></li>

<?php }
						echo '</ul></div></div>';
					}
				} else {
					$mgnot_template_found = esc_html__('No template found', 'magical-addons-for-elementor');
					echo '<h3 class="no-found">' . esc_html($mgnot_template_found) . '</h3>';
				}
				die();
			}
		}
	}

	Magical_Addons_Cloud_Library::init();
}

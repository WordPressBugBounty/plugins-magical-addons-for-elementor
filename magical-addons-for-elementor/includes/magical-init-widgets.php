<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 *  Magical addons widget init class
 */
class Magical_Addons_Widget_Init
{

	function __construct()
	{
		add_action('elementor/widgets/register', [$this, 'mg_addons_widget_init']);
	}



	public function mg_addons_widget_init($widgets_manager)
	{



		if (magical_addons_get_option('mg_slider', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/slider/mg-slider.php');
			$widgets_manager->register(new \Magical_Addons_Slider_Lite_Widget());
		}

		if (magical_addons_get_option('mg_postgrid', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/posts/posts-grid.php');
			$widgets_manager->register(new \Magical_Addons_Post_Grid_Widget());
		}
		if (magical_addons_get_option('mg_postlist', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/posts/posts-list.php');
			$widgets_manager->register(new \Magical_Addons_Post_List_Widget());
		}
		if (magical_addons_get_option('mg_sec_title', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/section-title.php');
			$widgets_manager->register(new \Magical_Addons_Section_Title_Widget());
		}
		if (magical_addons_get_option('mg_infobox', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/infobox-widget.php');
			$widgets_manager->register(new \Magical_Addons_Info_Box_Widget());
		}
		if (magical_addons_get_option('mg_card', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/card-widget.php');
			$widgets_manager->register(new \Magical_Addons_Card_Widget());
		}
		if (magical_addons_get_option('mg_hover_card', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/img-hover-card-widget.php');
			$widgets_manager->register(new \Magical_Addons_Img_Hover_Card_Widget());
		}
		if (magical_addons_get_option('mg_pricing_table', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/pricing-table-widget.php');
			$widgets_manager->register(new \Magical_Addons_Pricing_Table_Widget());
		}
		if (magical_addons_get_option('mg_tabs', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/tabs.php');
			$widgets_manager->register(new \Magical_Addons_Tabs_Widget());
		}
		if (magical_addons_get_option('mg_countdown', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/countdown-widget.php');
			$widgets_manager->register(new \Magical_Addons_Countdown_Widget());
		}

		if (magical_addons_get_option('mg_dual_heading', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/dual-heading-widget.php');
			$widgets_manager->register(new \Magical_Addons_Dual_Heading_Widget());
		}
		if (magical_addons_get_option('mg_text_effects', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/text-effects.php');
			$widgets_manager->register(new \Magical_Addons_Text_Effects_Widget());
		}
		if (magical_addons_get_option('mg_team_members', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/team-members-widget.php');
			$widgets_manager->register(new \Magical_Addons_Team_Member_Widget());
		}
		if (magical_addons_get_option('mg_timeline', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/timeline/timeline-widget.php');
			$widgets_manager->register(new \Magical_Addons_Timeline_Widget());
		}
		if (magical_addons_get_option('mg_accordion', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/accordion/accordion-widget.php');
			$widgets_manager->register(new \Magical_Addons_Accordion_Widget());
		}
		if (magical_addons_get_option('mg_aboutme', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/about-widget.php');
			$widgets_manager->register(new \Magical_Addons_About_Widget());
		}
		if (magical_addons_get_option('mg_progressbar', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/progressbar-widget.php');
			$widgets_manager->register(new \Magical_Addons_Progressbar_Widget());
		}

		if (magical_addons_get_option('mg_blockquote', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/qoute-widget.php');
			$widgets_manager->register(new \Magical_Addons_Blockquote_Widget());
		}
		if (magical_addons_get_option('mg_video_card', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/video-card.php');
			$widgets_manager->register(new \Magical_Addons_Video_Card_Widget());
		}
		if (magical_addons_get_option('mg_cf7', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/widget-cf7.php');
			$widgets_manager->register(new \Magical_Addons_CF7_Widget());
		}
		if (magical_addons_get_option('mg_wpforms', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/wpforms-widget.php');
			$widgets_manager->register(new \Magical_Addons_WPForm_Widget());
		}
		if (magical_addons_get_option('mg_sharebtn', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/share-buttons.php');
			$widgets_manager->register(new \Magical_Addons_Share_Buttons_Widget());
		}
		if (magical_addons_get_option('mg_piechart', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/piechart-widget.php');
			$widgets_manager->register(new \Magical_Addons_Pie_Chart_Widget());
		}
		if (magical_addons_get_option('mg_img_comparison', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/image-comparison.php');
			$widgets_manager->register(new \Magical_Addons_Img_Comparison_Widget());
		}
		if (magical_addons_get_option('mg_imgaccordion', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/image-accordion.php');
			$widgets_manager->register(new \Magical_Addons_Img_Accordion_Widget());
		}
		if (magical_addons_get_option('mg_content_reveal', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/content-reveal.php');
			$widgets_manager->register(new \Magical_Addons_Content_Reveal_Widget());
		}

		// Flip Box Widget
		if (magical_addons_get_option('mg_flipbox', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/flipbox-widget.php');
			$widgets_manager->register(new \Magical_Addons_Flip_Box_Widget());
		}
		// Call To Action Widget
		if (magical_addons_get_option('mg_call_to_action', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/call-to-action.php');
			$widgets_manager->register(new \Magical_Addons_Call_To_Action_Widget());
		}
		if (magical_addons_get_option('mg_dualbtn', 'on') == 'on') {
			// Call To Action Widget
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/dual-button.php');
			$widgets_manager->register(new \Magical_Addons_Dual_Button_Widget());
		}
		if (magical_addons_get_option('mg_iconlist', 'on') == 'on') {
			// Feature List Widget
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/icon-list.php');
			$widgets_manager->register(new \Magical_Addons_Icon_List_Widget());
		}
		if (magical_addons_get_option('mg_imgsmooth_scroll', 'on') == 'on') {
			// Feature List Widget
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/image-smooth-scroll.php');
			$widgets_manager->register(new \Magical_Addons_Img_Smooth_Scroll_Widget());
		}
		if (magical_addons_get_option('mg_infolist', 'on') == 'on') {
			// Feature List Widget
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/info-list.php');
			$widgets_manager->register(new \Magical_Addons_Info_List_Widget());
		}
		if (magical_addons_get_option('mg_etemplate', 'on') == 'on') {
			// Feature List Widget
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/elementor-template.php');
			$widgets_manager->register(new \Magical_Addons_Elementor_Template_Widget());
		}
		if (magical_addons_get_option('mg_scroll_top', 'on') == 'on') {
			// Feature List Widget
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/scroll-top.php');
			$widgets_manager->register(new \Magical_Addons_Scroll_Top_Widget());
		}
		if (magical_addons_get_option('mg_site_logo', 'on') == 'on') {
			// Feature List Widget
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/site-logo.php');
			$widgets_manager->register(new \Magical_Addons_Site_Logo_Widget());
		}
		if (magical_addons_get_option('mg_cattag_list', 'on') == 'on') {
			// Feature List Widget
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/cattag-list.php');
			$widgets_manager->register(new \Magical_Addons_CatTag_List_Widget());
		}
		if (magical_addons_get_option('mg_searchbar', 'on') == 'on') {
			// Feature List Widget
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/search-bar.php');
			$widgets_manager->register(new \Magical_Addons_Search_Bar_Widget());
		}
		if (magical_addons_get_option('mg_navmenu', 'on') == 'on') {
			// Feature List Widget
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/nav-menu/nav-menu.php');
			$widgets_manager->register(new \Magical_Addons_Nav_Menu_Widget());
		}
		if (magical_addons_get_option('mg_project_details', 'on') == 'on' && magical_addons_get_option('bk_project_details_widget', 'on') == 'on') {
			// project details Widget
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/project-details.php');
			$widgets_manager->register(new \Magical_Addons_Project_Details());
		}
		if (magical_addons_get_option('mg_data_table', 'on') == 'on') {
			// Feature List Widget
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/data-table.php');
			$widgets_manager->register(new \Magical_Addons_Data_Table_Widget());
		}
		if (magical_addons_get_option('mg_mailchimp', 'on') == 'on') {
			// Feature List Widget
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/mailchimp-widget.php');
			$widgets_manager->register(new \Magical_Addons_Mailchimp_Widget());
		}

		// banner Widget
		if (magical_addons_get_option('mg_banner', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/banner.php');
			$widgets_manager->register(new \Magical_Addons_Banner_Widget());
		}

		// Advanced Skillbars
		if (magical_addons_get_option('mg_skillbar', 'on') == 'on') {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/advance-skill-bars.php');
			$widgets_manager->register(new \Magical_Addons_Skill_Bars_Widget());
		}

		// Anything Carousel (requires Elementor 3.16+ for Nested Elements API)
		if (
			magical_addons_get_option('mg_carousel_everything', 'on') == 'on'
			&& defined('ELEMENTOR_VERSION')
			&& version_compare(ELEMENTOR_VERSION, '3.16.0', '>=')
		) {
			require_once(MAGICAL_ADDON_PATH . '/includes/widgets/anything-carousel/anything-carousel.php');
			$widgets_manager->register(new \Magical_Addons_Anything_Carousel_Widget());
		}
	}
}

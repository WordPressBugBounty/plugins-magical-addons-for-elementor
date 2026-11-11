<?php
if (!defined('ABSPATH')) exit; // Exit if accessed directly

class Magical_Addons_Custom_CSS
{

    public function __construct()
    {
        // Add Custom CSS field in Section, Column, and Widget Advanced Tab
        add_action('elementor/element/section/section_advanced/after_section_end', [$this, 'add_custom_css_control'], 10, 2);
        add_action('elementor/element/column/section_advanced/after_section_end', [$this, 'add_custom_css_control'], 10, 2);
        add_action('elementor/element/common/_section_style/after_section_end', [$this, 'add_custom_css_control'], 10, 2);
        // Add Custom CSS field for Container element
        add_action('elementor/element/container/section_layout/after_section_end', [$this, 'add_custom_css_control'], 10, 2);

        // Inject custom CSS into Elementor's per-document Post CSS compilation (works on frontend, editor preview, Theme Builder, and Containers)
        add_action('elementor/element/parse_css', [$this, 'add_post_css'], 10, 2);

        // Enqueue JavaScript to update CSS in real-time
        add_action('elementor/editor/after_enqueue_scripts', [$this, 'enqueue_editor_scripts']);
    }

    // Add Custom CSS Control
    public function add_custom_css_control($element, $args)
    {
        $element->start_controls_section(
            'magical_custom_css_section',
            [
                'label' => __('Magical Custom CSS', 'magical-addons-for-elementor'),
                'tab' => \Elementor\Controls_Manager::TAB_ADVANCED,
            ]
        );

        $element->add_control(
            'magical_custom_css',
            [
                'label' => __('Custom CSS', 'magical-addons-for-elementor'),
                'type' => \Elementor\Controls_Manager::CODE,
                'language' => 'css',
                'rows' => 10,
                'description' => __('Add your custom CSS for this element. Use "selector" to target this specific element.', 'magical-addons-for-elementor'),
                'render_type' => 'none', // Changed from 'ui' to 'none' to prevent default rendering
                'separator' => 'none',
                'show_label' => true,
            ]
        );

        $element->end_controls_section();
    }

    /**
     * Compile element's Magical Custom CSS into Elementor's Post CSS file.
     *
     * @param \Elementor\Core\Files\CSS\Post $post_css Post CSS instance.
     * @param \Elementor\Element_Base        $element  Element instance.
     */
    public function add_post_css($post_css, $element)
    {
        if ($post_css instanceof \Elementor\Core\Files\CSS\Dynamic_CSS) {
            return;
        }

        $element_settings = $element->get_settings();
        if (empty($element_settings['magical_custom_css'])) {
            return;
        }

        $css = trim($element_settings['magical_custom_css']);
        if (empty($css)) {
            return;
        }

        $css = str_replace('selector', $post_css->get_element_unique_selector($element), $css);
        $css = wp_strip_all_tags($css);

        $post_css->get_stylesheet()->add_raw_css($css);
    }

    // Enqueue JavaScript to Apply CSS Live in Elementor Editor
    public function enqueue_editor_scripts()
    {
        // Add a version timestamp for cache busting during development
        $version = defined('WP_DEBUG') && WP_DEBUG ? time() : MAGICAL_ADDON_VERSION;

        wp_enqueue_script(
            'magical-custom-css-live',
            MAGICAL_ADDON_ASSETS . 'js/custom-csslive.js',
            ['jquery', 'elementor-editor'],
            $version,
            true
        );
    }
}

// Initialize the class
new Magical_Addons_Custom_CSS();

<?php


use Elementor\Controls_Manager;
use Elementor\Widget_Base;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

class mg_ElementorTemplate extends Widget_Base
{
    use mgProHelpLink;
    /**
     * Get widget name.
     *
     * Retrieve Blank widget name.
     *
     * @return string Widget name.
     * @since 1.0.0
     * @access public
     *
     */
    public function get_name()
    {
        return 'mg_elementor_template';
    }

    /**
     * Get widget title.
     *
     * Retrieve Blank widget title.
     *
     * @return string Widget title.
     * @since 1.0.0
     * @access public
     *
     */
    public function get_title()
    {
        return __('MG Template Insert', 'magical-addons-for-elementor');
    }

    /**
     * Get widget icon.
     *
     * Retrieve Blank widget icon.
     *
     * @return string Widget icon.
     * @since 1.0.0
     * @access public
     *
     */
    public function get_icon()
    {
        return 'eicon-document-file';
    }

    /**
     * Get widget categories.
     *
     * Retrieve the list of categories the Blank widget belongs to.
     *
     * @return array Widget categories.
     * @since 1.0.0
     * @access public
     *
     */
    public function get_categories()
    {
        return ['magical'];
    }
    public function get_keywords()
    {
        return ['mg', 'elementor', 'template', 'insert', 'page'];
    }


    protected function register_controls()
    {

        // Section: General ----------
        $this->start_controls_section(
            'section_general',
            [
                'label' => esc_html__('Insert Template', 'magical-addons-for-elementor'),
            ]
        );

        $templates_select = [
            '0' => esc_html__('Select Saved Template', 'magical-addons-for-elementor'),
        ];

        // Get All Templates
        $templates = get_posts([
            'post_type'      => 'elementor_library',
            'post_status'    => 'publish',
            'posts_per_page' => 200,
            'orderby'        => 'title',
            'order'          => 'ASC',
            'no_found_rows'  => true,
            'meta_query'     => [
                [
                    'key'     => '_elementor_template_type',
                    'value'   => ['page', 'section', 'container'],
                    'compare' => 'IN',
                ],
            ],
        ]);

        if (!empty($templates)) {
            foreach ($templates as $template) {
                $templates_select[$template->ID] = esc_html($template->post_title);
            }
        }

        $this->add_control(
            'select_template',
            [
                'label' => esc_html__('Select Template', 'magical-addons-for-elementor'),
                'type' => Controls_Manager::SELECT2,
                'options' => $templates_select,

            ]
        );

        // Restore original Post Data
        wp_reset_postdata();

        $this->end_controls_section(); // End Controls Section
        $this->link_pro_added();
    }


    protected function render()
    {
        // Get Settings
        $settings = $this->get_settings();
        $template_id = isset($settings['select_template']) ? absint($settings['select_template']) : 0;

        if (!$template_id || 'publish' !== get_post_status($template_id) || 'elementor_library' !== get_post_type($template_id)) {
            echo '<div class="mg-etemplate-not">' . esc_html__('Please select a valid template for display!! If the template list is empty then you need to add template first!!!', 'magical-addons-for-elementor') . '</div>';
            return;
        }

        // Prevent direct or nested cyclic recursion
        static $rendering_stack = [];
        if ($template_id === get_the_ID() || isset($rendering_stack[$template_id])) {
            return;
        }

        if (post_password_required($template_id)) {
            return;
        }

        $rendering_stack[$template_id] = true;
        echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display($template_id, true); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        unset($rendering_stack[$template_id]);
    }
}

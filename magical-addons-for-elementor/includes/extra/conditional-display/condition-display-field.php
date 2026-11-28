<?php

/**
 * Magical Addons Conditional Display
 * 
 * Adds conditional display functionality to Elementor widgets
 */

// If this file is called directly, abort.
if (!defined('ABSPATH')) {
    exit;
}

class Magical_Conditional_Display_field
{
    /**
     * Instance of the class
     * @var Magical_Conditional_Display_field
     */
    private static $instance = null;

    /**
     * Get instance of the class
     */
    public static function get_instance()
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Class constructor
     */
    public function __construct()
    {
        // Add conditional controls to all widget types
        add_action('elementor/element/common/_section_style/after_section_end', [$this, 'register_controls']);

        // Add to sections, columns, and flexbox containers
        add_action('elementor/element/section/section_advanced/after_section_end', [$this, 'register_controls']);
        add_action('elementor/element/column/section_advanced/after_section_end', [$this, 'register_controls']);
        add_action('elementor/element/container/section_layout/after_section_end', [$this, 'register_controls']);
    }

    /**
     * Register controls for conditional display
     */
    public function register_controls($element)
    {
        $element->start_controls_section(
            'mg_section_conditional_display',
            [
                'tab' => \Elementor\Controls_Manager::TAB_ADVANCED,
                'label' => __('Magical Conditional Display', 'magical-addons-for-elementor'),
            ]
        );

        $element->add_control(
            'mg_conditional_display_enable',
            [
                'label' => __('Enable Conditional Display', 'magical-addons-for-elementor'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => '',
                'label_on' => __('Yes', 'magical-addons-for-elementor'),
                'label_off' => __('No', 'magical-addons-for-elementor'),
                'separator' => 'before',
            ]
        );

        $element->add_control(
            'mg_conditional_display_notice',
            [
                'type' => \Elementor\Controls_Manager::RAW_HTML,
                'raw' => __('Note: Conditions are applied on the frontend only.', 'magical-addons-for-elementor'),
                'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
                'condition' => [
                    'mg_conditional_display_enable' => 'yes',
                ],
            ]
        );

        // Free version options
        $free_options = [
            'user_logged_in'  => __('User is logged in', 'magical-addons-for-elementor'),
            'user_logged_out' => __('User is logged out', 'magical-addons-for-elementor'),
            'device_type'     => __('Device type is', 'magical-addons-for-elementor'),
        ];

        // Allow Pro to extend conditions
        $all_options = apply_filters('magical_addons_conditional_display_options', $free_options);

        $element->add_control(
            'mg_conditional_display_condition',
            [
                'label' => __('Display When', 'magical-addons-for-elementor'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'user_logged_in',
                'options' => $all_options,
                'condition' => [
                    'mg_conditional_display_enable' => 'yes',
                ],
            ]
        );

        // Device type condition (free feature)
        $element->add_control(
            'mg_conditional_device_type',
            [
                'label' => __('Select Device', 'magical-addons-for-elementor'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'mobile',
                'options' => [
                    'desktop' => __('Desktop', 'magical-addons-for-elementor'),
                    'tablet'  => __('Tablet', 'magical-addons-for-elementor'),
                    'mobile'  => __('Mobile', 'magical-addons-for-elementor'),
                ],
                'condition' => [
                    'mg_conditional_display_enable' => 'yes',
                    'mg_conditional_display_condition' => 'device_type',
                ],
            ]
        );

        // Hook for Pro version to register additional controls
        do_action('magical_addons_conditional_display_register_controls', $element, $this);

        $element->add_control(
            'mg_conditional_action',
            [
                'label' => __('Action', 'magical-addons-for-elementor'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'show',
                'options' => [
                    'show' => __('Show Element', 'magical-addons-for-elementor'),
                    'hide' => __('Hide Element', 'magical-addons-for-elementor'),
                ],
                'condition' => [
                    'mg_conditional_display_enable' => 'yes',
                ],
            ]
        );

        $element->end_controls_section();
    }

    /**
     * Get all user roles
     * @return array
     */
    public static function get_user_roles()
    {
        global $wp_roles;
        $roles = [];

        if (!isset($wp_roles)) {
            $wp_roles = new WP_Roles();
        }

        foreach ($wp_roles->roles as $role_key => $role) {
            $roles[$role_key] = $role['name'];
        }

        return $roles;
    }

    /**
     * Get all public post types
     * @return array
     */
    public static function get_post_types()
    {
        $post_types = [];
        $args = [
            'public' => true,
        ];

        $types = get_post_types($args, 'objects');

        foreach ($types as $type) {
            $post_types[$type->name] = $type->label;
        }

        return $post_types;
    }
}

// Initialize the class
Magical_Conditional_Display_field::get_instance();

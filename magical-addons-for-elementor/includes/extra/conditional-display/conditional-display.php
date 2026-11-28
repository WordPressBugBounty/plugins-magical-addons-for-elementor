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

require_once MAGICAL_ADDON_PATH . 'includes/extra/conditional-display/condition-display-field.php';
require_once MAGICAL_ADDON_PATH . 'includes/extra/conditional-display/mobile-detect.php';

class Magical_Conditional_Display
{
    /**
     * Instance of the class
     * @var Magical_Conditional_Display
     */
    private static $instance = null;

    /**
     * Element IDs evaluated as hidden on the current request.
     *
     * @var array
     */
    private $elements_to_hide = [];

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
     * Constructor
     */
    public function __construct()
    {
        // Evaluate conditions before element rendering on frontend
        add_action('elementor/frontend/widget/before_render', [$this, 'apply_conditional_display']);
        add_action('elementor/frontend/section/before_render', [$this, 'apply_conditional_display']);
        add_action('elementor/frontend/column/before_render', [$this, 'apply_conditional_display']);
        add_action('elementor/frontend/container/before_render', [$this, 'apply_conditional_display']);

        // Prevent markup output (wrapper + content) for hidden elements across all element types
        add_filter('elementor/frontend/widget/should_render', [$this, 'should_render_element'], 999, 2);
        add_filter('elementor/frontend/section/should_render', [$this, 'should_render_element'], 999, 2);
        add_filter('elementor/frontend/column/should_render', [$this, 'should_render_element'], 999, 2);
        add_filter('elementor/frontend/container/should_render', [$this, 'should_render_element'], 999, 2);

        // Mark conditional elements dynamic so Elementor element caching does not serve stale visibility
        add_filter('elementor/element/is_dynamic_content', [$this, 'filter_dynamic_content'], 10, 3);
    }

    /**
     * Mark elements with Conditional Display enabled as dynamic for Elementor caching.
     *
     * @param bool                    $is_dynamic Whether the element is dynamic.
     * @param array                   $raw_data   Element raw data.
     * @param \Elementor\Element_Base $element    Element instance.
     * @return bool
     */
    public function filter_dynamic_content($is_dynamic, $raw_data, $element)
    {
        if (!empty($raw_data['settings']['mg_conditional_display_enable']) && 'yes' === $raw_data['settings']['mg_conditional_display_enable']) {
            return true;
        }
        return $is_dynamic;
    }

    /**
     * Prevent Elementor from rendering wrapper or inner markup for hidden elements.
     *
     * @param bool                    $should_render Whether to render element.
     * @param \Elementor\Element_Base $element       Element instance.
     * @return bool
     */
    public function should_render_element($should_render, $element)
    {
        if (!$should_render) {
            return false;
        }

        if ($element && isset($this->elements_to_hide[$element->get_id()])) {
            return false;
        }

        return $should_render;
    }

    /**
     * Apply conditional display logic on the frontend
     */
    public function apply_conditional_display($element)
    {
        if (class_exists('\Elementor\Plugin') && \Elementor\Plugin::$instance->editor->is_edit_mode()) {
            return;
        }

        $settings = $element->get_settings_for_display();

        // Check if conditional display is enabled
        if (empty($settings['mg_conditional_display_enable']) || 'yes' !== $settings['mg_conditional_display_enable']) {
            return;
        }

        $condition = $settings['mg_conditional_display_condition'] ?? '';
        $action = $settings['mg_conditional_action'] ?? 'show';
        $should_display = $this->check_condition($condition, $settings);

        // If action is 'hide', invert the condition
        if ($action === 'hide') {
            $should_display = !$should_display;
        }

        // Hide element if condition is not met
        if (!$should_display) {
            $this->elements_to_hide[$element->get_id()] = true;

            // Widget content fallback for filters/integrations running before should_render
            if ($element->get_type() === 'widget') {
                static $widget_filter_added = false;
                if (!$widget_filter_added) {
                    add_filter('elementor/widget/render_content', function ($content, $widget) {
                        if (isset($this->elements_to_hide[$widget->get_id()])) {
                            return '';
                        }
                        return $content;
                    }, 999, 2);
                    $widget_filter_added = true;
                }
            }

            // CSS fallback if any downstream filter re-enables rendering
            $element->add_render_attribute('_wrapper', 'style', 'display: none !important;');
        }
    }

    /**
     * Check if condition is met
     *
     * @param string $condition The condition key.
     * @param array  $settings  The element display settings.
     * @return bool
     */
    public function check_condition($condition, $settings)
    {
        switch ($condition) {
            case 'user_logged_in':
                return is_user_logged_in();

            case 'user_logged_out':
                return !is_user_logged_in();

            case 'device_type':
                $device = $settings['mg_conditional_device_type'] ?? 'mobile';
                return $this->is_device_type($device);

            default:
                // Allow Pro or extensions to evaluate custom conditions
                return apply_filters('magical_addons_conditional_display_evaluate', true, $condition, $settings, $this);
        }
    }

    /**
     * Format time to H:i format
     * This handles the DATE_TIME picker format
     * 
     * @param string $time Time string from DATE_TIME picker
     * @return string Formatted time in H:i format
     */
    public static function format_time($time)
    {
        if (preg_match('/^\d{2}:\d{2}$/', $time)) {
            return $time;
        }

        $timestamp = strtotime($time);
        if ($timestamp === false) {
            return '00:00';
        }

        return gmdate('H:i', $timestamp);
    }

    /**
     * Format date to Y-m-d format
     * This handles the DATE_TIME picker format
     * 
     * @param string $date Date string from DATE_TIME picker
     * @return string Formatted date in Y-m-d format
     */
    public static function format_date($date)
    {
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return $date;
        }

        $timestamp = strtotime($date);
        if ($timestamp === false) {
            return gmdate('Y-m-d', current_time('timestamp', true));
        }

        return gmdate('Y-m-d', $timestamp);
    }

    /**
     * Check device type
     * @return bool
     */
    public function is_device_type($device)
    {
        $detect = new Magical_Addons_Mobile_Detect();

        switch ($device) {
            case 'desktop':
                return !$detect->isMobile() && !$detect->isTablet();

            case 'tablet':
                return $detect->isTablet();

            case 'mobile':
                return $detect->isMobile() && !$detect->isTablet();

            default:
                return false;
        }
    }
}

// Initialize the class
Magical_Conditional_Display::get_instance();

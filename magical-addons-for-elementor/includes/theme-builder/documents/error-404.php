<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! class_exists( 'Magical_Addons_TB_Document_Error_404' ) ) {

	class Magical_Addons_TB_Document_Error_404 extends Magical_Addons_TB_Document {

		public static function get_type() {
			return 'error-404';
		}

		protected static function get_location() {
			return 'error-404';
		}

		protected static function get_condition_type() {
			return 'singular';
		}

		public static function get_title() {
			return __( '404 Page', 'magical-addons-for-elementor' );
		}

		public static function get_icon() {
			return 'eicon-error-404';
		}
	}
}

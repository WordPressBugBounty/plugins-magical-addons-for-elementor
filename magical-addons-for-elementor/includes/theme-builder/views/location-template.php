<?php
/**
 * Magical Theme Builder - full-width page template for content locations.
 *
 * Returned from template_include for single/archive/search/404 locations.
 * The header/footer still flow through get_header()/get_footer(), which are
 * intercepted by Magical_Addons_TB_Locations when header/footer templates exist.
 *
 * @package Magical_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$magical_addons_tb_location = magical_addons_tb()->locations->get_current_location();

if ( ! $magical_addons_tb_location ) {
	return;
}

get_header();

/**
 * Fires before the location content is printed on the page template.
 *
 * @param string $magical_addons_tb_location Location name.
 */
do_action( 'magical_addons_tb/before_location_content', $magical_addons_tb_location );
?>
<main class="mgtb-site-main mgtb-content-location-<?php echo esc_attr( $magical_addons_tb_location ); ?>" role="main">
	<?php magical_addons_tb()->locations->do_location( $magical_addons_tb_location ); ?>
</main>
<?php
/**
 * Fires after the location content was printed on the page template.
 *
 * @param string $magical_addons_tb_location Location name.
 */
do_action( 'magical_addons_tb/after_location_content', $magical_addons_tb_location );

get_footer();

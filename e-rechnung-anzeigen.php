<?php
/**
 * Plugin Name:       E-Rechnung anzeigen
 * Plugin URI:        https://github.com/looksgoods/e-rechnung-anzeigen
 * Description:       Lets visitors open German e-invoices (XRechnung UBL/CII, ZUGFeRD 2.x, Factur-X) in the browser and check them. The file is read in the visitor's browser and never uploaded to your server. Shortcode [e_rechnung_anzeigen] or block "E-Rechnung anzeigen".
 * Version:           0.1.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            looksgoods
 * Author URI:        https://looksgoods.de/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       e-rechnung-anzeigen
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ERANZ_VERSION', '0.1.0' );

/**
 * Register scripts and styles. They are only enqueued on pages that show the viewer.
 */
function eranz_register_assets() {
	$base = plugin_dir_url( __FILE__ ) . 'assets/';
	wp_register_script( 'eranz-reader', $base . 'xrechnung-reader.js', array(), ERANZ_VERSION, true );
	wp_register_script( 'eranz-viewer', $base . 'viewer.js', array( 'eranz-reader' ), ERANZ_VERSION, true );
	wp_register_script( 'eranz-glue', $base . 'erv.js', array( 'eranz-viewer' ), ERANZ_VERSION, true );
	wp_register_style( 'eranz-style', $base . 'erv.css', array(), ERANZ_VERSION );
}
add_action( 'init', 'eranz_register_assets' );

/**
 * Markup of the viewer. The shared viewer script works with fixed element IDs,
 * so only the first viewer on a page is rendered.
 *
 * @param array|string $atts Shortcode attributes.
 * @return string
 */
function eranz_render( $atts = array() ) {
	static $shown = false;
	if ( $shown ) {
		return '';
	}
	$shown = true;

	$atts = shortcode_atts(
		array(
			'beispiel' => 'ja',
		),
		is_array( $atts ) ? $atts : array(),
		'e_rechnung_anzeigen'
	);

	wp_enqueue_script( 'eranz-glue' );
	wp_enqueue_style( 'eranz-style' );

	$sample = ( 'nein' !== strtolower( (string) $atts['beispiel'] ) );

	ob_start();
	?>
	<div class="erv" data-erv>
		<label class="drop nicht-drucken" id="erv-drop">
			<b><?php esc_html_e( 'E-Rechnung hier hineinziehen oder klicken', 'e-rechnung-anzeigen' ); ?></b>
			<span><?php esc_html_e( 'XRechnung (UBL oder CII), ZUGFeRD 2.x und Factur-X als PDF oder XML. Die Datei wird nur in Ihrem Browser gelesen und nicht hochgeladen.', 'e-rechnung-anzeigen' ); ?></span>
			<input type="file" id="erv-datei" accept=".xml,.pdf,application/xml,text/xml,application/pdf" hidden>
		</label>
		<p class="nicht-drucken erv-knoepfe">
			<?php if ( $sample ) : ?>
				<button type="button" id="erv-beispiel" data-url="<?php echo esc_url( plugin_dir_url( __FILE__ ) . 'assets/beispiel-xrechnung.xml' ); ?>"><?php esc_html_e( 'Beispielrechnung ansehen', 'e-rechnung-anzeigen' ); ?></button>
			<?php endif; ?>
			<button type="button" id="er-drucken" hidden><?php esc_html_e( 'Drucken / als PDF speichern', 'e-rechnung-anzeigen' ); ?></button>
		</p>
		<div id="er-meldung" role="status" aria-live="polite"></div>
		<div id="er-ausgabe"></div>
		<p class="klein nicht-drucken"><?php esc_html_e( 'Die Prüfung ist eine Plausibilitätsprüfung der Pflichtangaben und Summen, kein Ersatz für den amtlichen KoSIT-Validator.', 'e-rechnung-anzeigen' ); ?></p>
	</div>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'e_rechnung_anzeigen', 'eranz_render' );

/**
 * Block "E-Rechnung anzeigen" (server-side rendered, no build step).
 */
function eranz_register_block() {
	wp_register_script(
		'eranz-block',
		plugin_dir_url( __FILE__ ) . 'assets/block.js',
		array( 'wp-blocks', 'wp-element', 'wp-i18n', 'wp-components', 'wp-block-editor' ),
		ERANZ_VERSION,
		true
	);
	register_block_type(
		'eranz/e-rechnung-anzeigen',
		array(
			'api_version'     => 2,
			'editor_script'   => 'eranz-block',
			'render_callback' => function ( $attributes ) {
				return eranz_render( array( 'beispiel' => empty( $attributes['beispiel'] ) ? 'nein' : 'ja' ) );
			},
			'attributes'      => array(
				'beispiel' => array(
					'type'    => 'boolean',
					'default' => true,
				),
			),
		)
	);
}
add_action( 'init', 'eranz_register_block' );

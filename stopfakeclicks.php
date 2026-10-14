<?php
/**
 * Plugin Name:       stopfakeclicks – Bot Blocker for Google Ads
 * Plugin URI:        https://stopfakeclicks.com/setup/woocommerce
 * Description:       Spots bots and repeat clickers that arrive from your Google Ads and blocks them in Google Ads. Real shoppers who add to cart or buy are never blocked.
 * Version:           1.0.2
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            stopfakeclicks
 * Author URI:        https://stopfakeclicks.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       stopfakeclicks-bot-blocker
 * WC requires at least: 7.0
 * WC tested up to:   11.2
 */

defined( 'ABSPATH' ) || exit;

define( 'STOPFAKECLICKS_VERSION', '1.0.2' );
define( 'STOPFAKECLICKS_OPTION', 'stopfakeclicks_site_key' );

/** The site key from the stopfakeclicks dashboard, or '' when not set or not valid. */
function stopfakeclicks_site_key() {
	$key = (string) get_option( STOPFAKECLICKS_OPTION, '' );
	return preg_match( '/^sk_[a-f0-9]{20}$/', $key ) ? $key : '';
}

/*
 * Storefront tag (bundled in assets/sfc.js). It only reports visits that arrive from a Google ad
 * (gclid, gbraid or wbraid), sets no cookies and loads after the page. It already recognises WooCommerce add-to-cart
 * buttons, the AJAX "added_to_cart" event and the Cart and Checkout blocks.
 */
add_action( 'wp_enqueue_scripts', function () {
	$key = stopfakeclicks_site_key();
	if ( '' === $key || is_admin() ) {
		return;
	}
	/** Lets a consent plugin stop the tag: add_filter( 'stopfakeclicks_load_tag', '__return_false' ). */
	if ( ! apply_filters( 'stopfakeclicks_load_tag', true ) ) {
		return;
	}
	wp_enqueue_script( 'stopfakeclicks', plugins_url( 'assets/sfc.js', __FILE__ ), array(), STOPFAKECLICKS_VERSION, array( 'strategy' => 'async', 'in_footer' => false ) );
} );

add_filter( 'script_loader_tag', function ( $tag, $handle ) {
	if ( 'stopfakeclicks' !== $handle ) {
		return $tag;
	}
	return str_replace( ' src=', ' data-sfc="' . esc_attr( stopfakeclicks_site_key() ) . '" src=', $tag );
}, 10, 2 );

/*
 * Purchase: a buyer who came from an ad is trusted for good. Sent once per order from the
 * order-received page; the tag only reports it if this visitor arrived from an ad.
 */
add_action( 'woocommerce_thankyou', function ( $order_id ) {
	if ( '' === stopfakeclicks_site_key() || ! $order_id ) {
		return;
	}
	$order = wc_get_order( $order_id );
	if ( ! $order || $order->get_meta( '_sfc_purchase_sent' ) ) {
		return;
	}
	$order->update_meta_data( '_sfc_purchase_sent', '1' );
	$order->save();
	wp_print_inline_script_tag( '(function f(n){if(window.sfc&&window.sfc.purchase){window.sfc.purchase()}else if(n<40){setTimeout(function(){f(n+1)},250)}})(0);' );
} );

/* WooCommerce: declare compatibility with order storage (HPOS) and the Cart and Checkout blocks. */
add_action( 'before_woocommerce_init', function () {
	if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
	}
} );

/* ---------- Settings: Settings > stopfakeclicks ---------- */

add_action( 'admin_init', function () {
	register_setting( 'stopfakeclicks', STOPFAKECLICKS_OPTION, array(
		'type'              => 'string',
		'sanitize_callback' => function ( $value ) {
			$value = strtolower( trim( (string) $value ) );
			if ( '' !== $value && ! preg_match( '/^sk_[a-f0-9]{20}$/', $value ) ) {
				add_settings_error( STOPFAKECLICKS_OPTION, 'sfc_bad_key', __( 'That does not look like a stopfakeclicks site key. It starts with sk_ and is shown in your stopfakeclicks dashboard on the Google Ads script page.', 'stopfakeclicks-bot-blocker' ) );
				return get_option( STOPFAKECLICKS_OPTION, '' );
			}
			return $value;
		},
		'default'           => '',
	) );
} );

add_action( 'admin_menu', function () {
	add_options_page( 'stopfakeclicks', 'stopfakeclicks', 'manage_options', 'stopfakeclicks', 'stopfakeclicks_settings_page' );
} );

function stopfakeclicks_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$key = stopfakeclicks_site_key();
	?>
	<div class="wrap">
		<h1>stopfakeclicks</h1>
		<p><?php esc_html_e( 'Bots and repeat clickers burn your Google Ads budget. This plugin adds the stopfakeclicks tag to your shop and tells stopfakeclicks when a visitor from an ad adds to cart or buys, so real shoppers are never blocked.', 'stopfakeclicks-bot-blocker' ); ?></p>
		<?php if ( $key ) : ?>
			<p><strong style="color:#008a20">&#10003; <?php esc_html_e( 'The tag is on.', 'stopfakeclicks-bot-blocker' ); ?></strong></p>
		<?php endif; ?>
		<form action="options.php" method="post">
			<?php settings_fields( 'stopfakeclicks' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="sfc_site_key"><?php esc_html_e( 'Site key', 'stopfakeclicks-bot-blocker' ); ?></label></th>
					<td>
						<input name="<?php echo esc_attr( STOPFAKECLICKS_OPTION ); ?>" id="sfc_site_key" type="text" class="regular-text code" value="<?php echo esc_attr( get_option( STOPFAKECLICKS_OPTION, '' ) ); ?>" placeholder="sk_..." autocomplete="off" spellcheck="false" />
						<p class="description">
							<?php
							printf(
								/* translators: %s: link to the stopfakeclicks dashboard */
								esc_html__( 'Your site key starts with sk_. Find it in your stopfakeclicks dashboard under Google Ads script, next to the Copy site key button. No account yet? %s', 'stopfakeclicks-bot-blocker' ),
								'<a href="https://stopfakeclicks.com/login" target="_blank" rel="noopener">' . esc_html__( 'Start the free 14-day trial', 'stopfakeclicks-bot-blocker' ) . '</a>'
							);
							?>
						</p>
						<p><a class="button button-secondary" href="https://stopfakeclicks.com/dashboard/script" target="_blank" rel="noopener"><?php esc_html_e( 'Get my site key', 'stopfakeclicks-bot-blocker' ); ?> &rarr;</a></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<h2><?php esc_html_e( 'Last step: the Google Ads script', 'stopfakeclicks-bot-blocker' ); ?></h2>
		<p><?php esc_html_e( 'Blocking happens inside Google Ads. Copy your script from the stopfakeclicks dashboard (Google Ads script), paste it in Google Ads under Tools > Bulk actions > Scripts, authorise it and set it to run hourly.', 'stopfakeclicks-bot-blocker' ); ?></p>
		<p><a class="button button-secondary" href="https://stopfakeclicks.com/dashboard/script" target="_blank" rel="noopener"><?php esc_html_e( 'Open my Google Ads script', 'stopfakeclicks-bot-blocker' ); ?> &rarr;</a></p>
	</div>
	<?php
}

add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), function ( $links ) {
	array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=stopfakeclicks' ) ) . '">' . esc_html__( 'Settings', 'stopfakeclicks-bot-blocker' ) . '</a>' );
	return $links;
} );

add_action( 'admin_notices', function () {
	if ( stopfakeclicks_site_key() || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && 'settings_page_stopfakeclicks' === $screen->id ) {
		return;
	}
	echo '<div class="notice notice-warning"><p>' . wp_kses_post( sprintf(
		/* translators: %s: link to the settings page */
		__( 'stopfakeclicks is installed but not protecting your ads yet. %s', 'stopfakeclicks-bot-blocker' ),
		'<a href="' . esc_url( admin_url( 'options-general.php?page=stopfakeclicks' ) ) . '">' . esc_html__( 'Add your site key', 'stopfakeclicks-bot-blocker' ) . '</a>'
	) ) . '</p></div>';
} );

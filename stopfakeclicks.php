<?php
/**
 * Plugin Name:       stopfakeclicks – Bot Blocker for Google Ads
 * Plugin URI:        https://stopfakeclicks.com/setup/woocommerce
 * Description:       Spots bots and repeat clickers that arrive from your Google Ads and blocks them in Google Ads. Real shoppers who add to cart or buy are never blocked.
 * Version:           1.6.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            stopfakeclicks
 * Author URI:        https://stopfakeclicks.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       stopfakeclicks-bot-blocker
 * WC requires at least: 7.0
 * WC tested up to:   11.3
 */

defined( 'ABSPATH' ) || exit;

define( 'STOPFAKECLICKS_VERSION', '1.6.0' );
if ( ! defined( 'STOPFAKECLICKS_CONNECT' ) ) {
	define( 'STOPFAKECLICKS_CONNECT', 'https://api.stopfakeclicks.com/connect/wordpress' ); // Overridable in wp-config.php for testing.
}
define( 'STOPFAKECLICKS_OPTION', 'stopfakeclicks_site_key' );
define( 'STOPFAKECLICKS_FP_OPTION', 'stopfakeclicks_device_fingerprint' ); // '1' (default) or '0'.

/** The site key from the stopfakeclicks dashboard, or '' when not set or not valid. */
function stopfakeclicks_site_key() {
	$key = (string) get_option( STOPFAKECLICKS_OPTION, '' );
	return preg_match( '/^sk_[a-f0-9]{20}$/', $key ) ? $key : '';
}

/*
 * Storefront tag (bundled in assets/sfc.js). It reports visits that arrive from a Google ad and, when
 * Website visits is on for the site in stopfakeclicks, counts page views (see readme, External service).
 * About ad visits: it reports only visits that arrive from a Google ad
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
	// With the device fingerprint switched off, the tag does not compute it at all (data-fp="off").
	// Exclude from JS delay/minify optimizers (WP Rocket, LiteSpeed, Autoptimize, Cloudflare Rocket Loader) so document.currentScript stays intact.
	$fp = '0' === get_option( STOPFAKECLICKS_FP_OPTION, '1' ) ? ' data-fp="off"' : '';
	if ( function_exists( 'is_order_received_page' ) && is_order_received_page() ) {
		$fp .= ' data-sfc-order="1"';
	}
	return str_replace( ' src=', ' data-sfc="' . esc_attr( stopfakeclicks_site_key() ) . '"' . $fp . ' data-no-optimize="1" data-nowprocket data-cfasync="false" src=', $tag );
}, 10, 2 );

/*
 * Purchase: bind the original ad visit id (sfc_v) to the order at checkout, and fire purchase on thank-you
 * only for paid/confirmed orders within 30 days using that bound visit id. Reopening an old order after
 * clicking a new ad cannot hijack the new visit, failed payments are ignored, and retries send the same id.
 */
add_action( 'woocommerce_after_order_notes', function () {
	if ( '' === stopfakeclicks_site_key() ) {
		return;
	}
	echo '<input type="hidden" name="sfc_visit_id" id="sfc_visit_id" value="">';
} );

add_action( 'woocommerce_checkout_create_order', function ( $order ) {
	if ( '' === stopfakeclicks_site_key() || ! $order ) {
		return;
	}
	if ( '' !== (string) $order->get_meta( '_sfc_visit_id' ) ) {
		return;
	}
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- WooCommerce checkout verifies its own nonce before firing woocommerce_checkout_create_order.
	$vid = isset( $_POST['sfc_visit_id'] ) ? strtolower( sanitize_text_field( wp_unslash( $_POST['sfc_visit_id'] ) ) ) : '';
	// phpcs:enable
	if ( preg_match( '/^[a-f0-9]{24}$/', $vid ) ) {
		$order->update_meta_data( '_sfc_visit_id', $vid );
	}
}, 10, 1 );

/*
 * Checkout Block (Store API): register `stopfakeclicks.visit_id` extension schema, pass the validated
 * `sfc_v` from Checkout Block JS via `setExtensionData('stopfakeclicks', {visit_id: value})` respecting
 * WP Consent API statistics consent, and bind `_sfc_visit_id` only on POST checkout finalization.
 */
add_action( 'woocommerce_blocks_loaded', function () {
	if ( ! function_exists( 'woocommerce_store_api_register_endpoint_data' ) ) {
		return;
	}
	$endpoint = class_exists( '\Automattic\WooCommerce\StoreApi\Schemas\V1\CheckoutSchema' )
		? \Automattic\WooCommerce\StoreApi\Schemas\V1\CheckoutSchema::IDENTIFIER
		: 'checkout';
	woocommerce_store_api_register_endpoint_data(
		array(
			'endpoint'        => $endpoint,
			'namespace'       => 'stopfakeclicks',
			'data_callback'   => function () {
				return array( 'visit_id' => '' );
			},
			'schema_callback' => function () {
				return array(
					'visit_id' => array(
						'description' => 'stopfakeclicks ad visit identifier',
						'type'        => array( 'string', 'null' ),
						'context'     => array( 'view', 'edit' ),
						'readonly'    => false,
					),
				);
			},
			'schema_type'     => ARRAY_A,
		)
	);
} );

add_action( 'wp_footer', function () {
	if ( '' === stopfakeclicks_site_key() || is_admin() ) {
		return;
	}
	if ( ! function_exists( 'is_checkout' ) || ! is_checkout() || ( function_exists( 'is_order_received_page' ) && is_order_received_page() ) ) {
		return;
	}
	wp_print_inline_script_tag(
		'(function(){function readVid(){try{if(typeof window.wp_has_consent==="function"&&!window.wp_has_consent("statistics"))return "";var raw=localStorage.getItem("sfc_v");if(!raw)return "";var d=JSON.parse(raw),nw=Date.now();if(d&&typeof d.t==="number"&&d.t>nw-2592e6&&d.t<=nw+3e5&&typeof d.v==="string"&&/^[a-f0-9]{24}$/i.test(d.v))return d.v.toLowerCase()}catch(e){}return ""}function sync(tries){try{var el=document.getElementById("sfc_visit_id");if(el){el.value=readVid();return}var d=window.wp&&window.wp.data&&window.wp.data.dispatch&&window.wp.data.dispatch("wc/store/checkout");if(d&&typeof d.setExtensionData==="function"){d.setExtensionData("stopfakeclicks",{visit_id:readVid()});return}}catch(e){}if(tries<20)setTimeout(function(){sync(tries+1)},250)}sync(0);document.addEventListener("wp_listen_for_consent_change",function(){sync(20)})})();'
	);
} );

add_action( 'woocommerce_store_api_checkout_update_order_from_request', function ( $order, $request ) {
	if ( ! $order || ! $request || 'POST' !== $request->get_method() || '' === stopfakeclicks_site_key() || '' !== (string) $order->get_meta( '_sfc_visit_id' ) ) {
		return;
	}
	$extensions = $request->get_param( 'extensions' );
	$vid        = is_array( $extensions ) && isset( $extensions['stopfakeclicks']['visit_id'] ) ? $extensions['stopfakeclicks']['visit_id'] : '';
	if ( is_string( $vid ) && preg_match( '/^[a-f0-9]{24}$/iD', $vid ) ) {
		$order->update_meta_data( '_sfc_visit_id', strtolower( $vid ) );
	}
}, 10, 2 );

/** Whether a WooCommerce order is eligible to report a confirmed purchase to stopfakeclicks. */
function stopfakeclicks_order_purchase_visit( $order, $now = null ) {
	if ( ! $order || '' === stopfakeclicks_site_key() ) {
		return '';
	}
	$status = method_exists( $order, 'get_status' ) ? (string) $order->get_status() : '';
	$paid   = ( method_exists( $order, 'is_paid' ) && $order->is_paid() ) || in_array( $status, array( 'processing', 'completed' ), true );
	if ( ! $paid ) {
		return '';
	}
	$created = method_exists( $order, 'get_date_created' ) ? $order->get_date_created() : null;
	$ts_now  = null === $now ? time() : (int) $now;
	if ( $created && ( $ts_now - $created->getTimestamp() ) >= 30 * DAY_IN_SECONDS ) {
		return '';
	}
	$vid = strtolower( (string) $order->get_meta( '_sfc_visit_id' ) );
	return preg_match( '/^[a-f0-9]{24}$/', $vid ) ? $vid : '';
}

add_action( 'woocommerce_thankyou', function ( $order_id ) {
	if ( ! $order_id || '' === stopfakeclicks_site_key() ) {
		return;
	}
	$order = wc_get_order( $order_id );
	$vid   = stopfakeclicks_order_purchase_visit( $order );
	if ( '' === $vid ) {
		return;
	}
	wp_print_inline_script_tag( '(function f(n){if(window.sfc&&window.sfc.purchase){window.sfc.purchase(' . wp_json_encode( $vid ) . ')}else if(n<40){setTimeout(function(){f(n+1)},250)}})(0);' );
} );

/* WooCommerce: declare compatibility with order storage (HPOS) and the Cart and Checkout blocks. */
add_action( 'before_woocommerce_init', function () {
	if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
	}
} );

/* ---------- Connect: sign in at stopfakeclicks and come back with the site key ---------- */

/**
 * The Connect link. stopfakeclicks signs the owner in (or opens a trial), then sends them back to
 * admin-post.php with the site key and this one-time state, which only this admin's session knows.
 */
function stopfakeclicks_connect_url() {
	$name  = 'stopfakeclicks_connect_' . get_current_user_id();
	$state = get_transient( $name );
	if ( ! is_string( $state ) || ! preg_match( '/^[A-Za-z0-9]{32}$/', $state ) ) {
		$state = wp_generate_password( 32, false );
		set_transient( $name, $state, 30 * MINUTE_IN_SECONDS );
	}
	return STOPFAKECLICKS_CONNECT
		. '?site=' . rawurlencode( home_url( '/' ) )
		. '&return=' . rawurlencode( admin_url( 'admin-post.php?action=stopfakeclicks_connect' ) )
		. '&state=' . rawurlencode( $state );
}

/* The way back from stopfakeclicks: check the state, store the key, show the settings page. */
add_action( 'admin_post_stopfakeclicks_connect', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to change these settings.', 'stopfakeclicks-bot-blocker' ) );
	}
	$name     = 'stopfakeclicks_connect_' . get_current_user_id();
	$expected = get_transient( $name );
	// The state is a one-time secret issued above for this admin; it plays the part of a nonce.
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$state = isset( $_GET['state'] ) ? sanitize_text_field( wp_unslash( $_GET['state'] ) ) : '';
	$key   = isset( $_GET['site_key'] ) ? strtolower( sanitize_text_field( wp_unslash( $_GET['site_key'] ) ) ) : '';
	// phpcs:enable
	$ok = is_string( $expected ) && '' !== $state && hash_equals( $expected, $state ) && preg_match( '/^sk_[a-f0-9]{20}$/', $key );
	if ( $ok ) {
		delete_transient( $name );
		update_option( STOPFAKECLICKS_OPTION, $key );
	}
	wp_safe_redirect( admin_url( 'options-general.php?page=stopfakeclicks&sfc_connected=' . ( $ok ? '1' : '0' ) ) );
	exit;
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
	register_setting( 'stopfakeclicks', STOPFAKECLICKS_FP_OPTION, array(
		'type'              => 'string',
		'sanitize_callback' => function ( $value ) {
			return '1' === (string) $value ? '1' : '0';
		},
		'default'           => '1',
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
		<?php
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only, set by our own redirect.
		$connected = isset( $_GET['sfc_connected'] ) ? sanitize_key( wp_unslash( $_GET['sfc_connected'] ) ) : '';
		?>
		<?php if ( '1' === $connected && $key ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Connected. stopfakeclicks is now watching the visits from your Google Ads.', 'stopfakeclicks-bot-blocker' ); ?></p></div>
		<?php elseif ( '0' === $connected ) : ?>
			<div class="notice notice-error"><p><?php esc_html_e( 'The connection did not finish. Click Connect again, or paste your site key below.', 'stopfakeclicks-bot-blocker' ); ?></p></div>
		<?php endif; ?>
		<?php if ( $key ) : ?>
			<p><strong style="color:#008a20">&#10003; <?php esc_html_e( 'The tag is on.', 'stopfakeclicks-bot-blocker' ); ?></strong></p>
		<?php else : ?>
			<h2><?php esc_html_e( 'Step 1: connect your site', 'stopfakeclicks-bot-blocker' ); ?></h2>
			<p><?php esc_html_e( 'Sign in to stopfakeclicks or start the free 14-day trial. You come back here with your site key filled in. Nothing is blocked during the first 7 days.', 'stopfakeclicks-bot-blocker' ); ?></p>
			<p><a class="button button-primary button-hero" href="<?php echo esc_url( stopfakeclicks_connect_url() ); ?>"><?php esc_html_e( 'Connect to stopfakeclicks', 'stopfakeclicks-bot-blocker' ); ?> &rarr;</a></p>
			<p class="description"><?php esc_html_e( 'Already have your site key? Paste it below instead.', 'stopfakeclicks-bot-blocker' ); ?></p>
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
				<tr>
					<th scope="row"><?php esc_html_e( 'Device fingerprint', 'stopfakeclicks-bot-blocker' ); ?></th>
					<td>
						<input type="hidden" name="<?php echo esc_attr( STOPFAKECLICKS_FP_OPTION ); ?>" value="0" />
						<label for="sfc_device_fp">
							<input name="<?php echo esc_attr( STOPFAKECLICKS_FP_OPTION ); ?>" id="sfc_device_fp" type="checkbox" value="1" <?php checked( '1', get_option( STOPFAKECLICKS_FP_OPTION, '1' ) ); ?> />
							<?php esc_html_e( 'Recognise the same device behind different IP addresses', 'stopfakeclicks-bot-blocker' ); ?>
						</label>
						<p class="description"><?php esc_html_e( 'For visits from an ad, the tag sends a short one-way hash of the browser (how it draws a test image, its graphics card and basic settings), never the raw values. With a consent plugin that uses the WP Consent API, it is only computed after marketing consent. Untick to stop it completely.', 'stopfakeclicks-bot-blocker' ); ?></p>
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
		'<a href="' . esc_url( admin_url( 'options-general.php?page=stopfakeclicks' ) ) . '">' . esc_html__( 'Connect your site', 'stopfakeclicks-bot-blocker' ) . '</a>'
	) ) . '</p></div>';
} );

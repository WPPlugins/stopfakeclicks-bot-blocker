<?php
// Removes the plugin's settings. Order notes (_sfc_purchase_sent) are harmless and left as they are.
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;
delete_option( 'stopfakeclicks_site_key' );
delete_option( 'stopfakeclicks_device_fingerprint' );

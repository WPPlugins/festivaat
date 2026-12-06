<?php
/**
 * Remove plugin data on uninstall (not on deactivation).
 */
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'atdse_options' );

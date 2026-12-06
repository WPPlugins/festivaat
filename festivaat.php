<?php
/**
 * Plugin Name:       FestivaAT – Festive & Weather Effects
 * Description:       Lightweight seasonal effects for any website: falling snow, apricot & peach blossoms, autumn leaves, coins and lucky money, plus Christmas and Lunar New Year (Tết) decorations. Every effect and every position can be switched on or off independently.
 * Version:           1.5.1
 * Requires at least: 5.3
 * Requires PHP:      7.0
 * Author:            An Tran Digital
 * Author URI:        https://antrandigital.com/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       festivaat
 * Domain Path:       /languages
 *
 * @package FestivaAT
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'ATDSE_Plugin' ) ) :

final class ATDSE_Plugin {

	const VERSION   = '1.5.1';
	const OPTION    = 'atdse_options';
	/** Option of the previous "Snow Falling" release — read once as a fallback so existing settings are kept. */
	const LEGACY_OPTION = 'snow_options';
	const PAGE_SLUG = 'atdse-settings';
	const HANDLE    = 'atdse';

	/** Decoration positions, each one fully independent. */
	const SLOTS = array( 'top_left', 'top_right', 'bottom_left', 'bottom_right', 'footer' );

	/** @var string */
	public static $file;

	public static function init( $file ) {
		self::$file = $file;

		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_front' ), 99 );
		add_action( 'admin_bar_menu', array( __CLASS__, 'admin_bar' ), 90 );
		// Saving settings → clear the page cache so visitors see the new settings right away.
		add_action( 'update_option_' . self::OPTION, array( __CLASS__, 'purge_page_cache' ) );
		add_action( 'add_option_' . self::OPTION, array( __CLASS__, 'purge_page_cache' ) );
		add_filter( 'script_loader_tag', array( __CLASS__, 'script_tag' ), 10, 2 );
		add_action( 'init', array( __CLASS__, 'load_textdomain' ) );

		if ( is_admin() ) {
			require_once plugin_dir_path( $file ) . 'includes/class-atdse-admin.php';
			ATDSE_Admin::init();
		}
	}

	/** Bundled translations (languages/). Language packs from translate.wordpress.org take priority. */
	public static function load_textdomain() {
		load_plugin_textdomain( 'festivaat', false, dirname( plugin_basename( self::$file ) ) . '/languages' ); // phpcs:ignore PluginCheck.CodeAnalysis.DiscouragedFunctions.load_plugin_textdomainFound
	}

	public static function url( $path = '' ) {
		return plugins_url( $path, self::$file );
	}

	/* ------------------------------------------------------------------ *
	 * Built-in image library
	 * ------------------------------------------------------------------ */

	/**
	 * file   : image in assets/images/ (with a .webp of the same name if webp = true)
	 * right  : dedicated right-side image (otherwise the left image is mirrored)
	 * w, h   : original size (keeps the ratio) ; dw: default display width
	 * noflip : never mirror on the right side (image contains text)
	 * Footer : dh = default display height, dy = default bottom offset.
	 */
	public static function presets() {
		$p = array(
			'corner' => array(
				'classic' => array( 'label' => __( 'Classic pine garland', 'festivaat' ), 'file' => 'topleft.png', 'right' => 'topright.png', 'webp' => true, 'w' => 144, 'h' => 150, 'dw' => 144, 'theme' => 'xmas' ),
				'lights'  => array( 'label' => __( 'Twinkling string lights', 'festivaat' ), 'file' => 'decor/corner-lights.svg', 'w' => 260, 'h' => 200, 'dw' => 220, 'theme' => 'xmas' ),
				'pine'    => array( 'label' => __( 'Pine wreath', 'festivaat' ), 'file' => 'decor/corner-pine.svg', 'w' => 300, 'h' => 240, 'dw' => 230, 'theme' => 'xmas' ),
				'bells'   => array( 'label' => __( 'Golden bells & bow', 'festivaat' ), 'file' => 'decor/corner-bells.svg', 'w' => 220, 'h' => 220, 'dw' => 170, 'theme' => 'xmas' ),
				'mai'     => array( 'label' => __( 'Apricot blossom branch (Tết)', 'festivaat' ), 'file' => 'decor/corner-mai.svg', 'w' => 320, 'h' => 260, 'dw' => 220, 'theme' => 'tet' ),
				'dao'     => array( 'label' => __( 'Peach blossom branch (Tết)', 'festivaat' ), 'file' => 'decor/corner-dao.svg', 'w' => 320, 'h' => 260, 'dw' => 220, 'theme' => 'tet' ),
				'lantern' => array( 'label' => __( 'Red lanterns', 'festivaat' ), 'file' => 'decor/corner-lantern.svg', 'w' => 220, 'h' => 250, 'dw' => 170, 'theme' => 'tet' ),
			),
			'bottom' => array(
				'classic' => array( 'label' => __( 'Classic snowy pine tree', 'festivaat' ), 'file' => 'bottomleft.png', 'webp' => true, 'w' => 174, 'h' => 180, 'dw' => 174, 'noflip' => true, 'theme' => 'xmas' ),
				'snowman' => array( 'label' => __( 'Snowman', 'festivaat' ), 'file' => 'decor/bottom-snowman.svg', 'w' => 190, 'h' => 226, 'dw' => 130, 'theme' => 'xmas' ),
				'tree'    => array( 'label' => __( 'Christmas tree', 'festivaat' ), 'file' => 'decor/bottom-tree.svg', 'w' => 180, 'h' => 242, 'dw' => 140, 'theme' => 'xmas' ),
				'gifts'   => array( 'label' => __( 'Gift boxes', 'festivaat' ), 'file' => 'decor/bottom-gifts.svg', 'w' => 210, 'h' => 174, 'dw' => 150, 'theme' => 'xmas' ),
				'lixi'    => array( 'label' => __( 'Lucky envelopes & apricot blossoms', 'festivaat' ), 'file' => 'decor/bottom-lixi.svg', 'w' => 210, 'h' => 176, 'dw' => 150, 'theme' => 'tet' ),
			),
			'footer' => array(
				'classic' => array( 'label' => __( 'Classic snowy hills', 'festivaat' ), 'file' => 'ft.png', 'webp' => true, 'w' => 1600, 'h' => 104, 'dh' => 104, 'dy' => -50, 'theme' => 'xmas' ),
				'snow'    => array( 'label' => __( 'Soft snow layer', 'festivaat' ), 'file' => 'decor/footer-snow.svg', 'w' => 800, 'h' => 100, 'dh' => 70, 'dy' => -10, 'theme' => 'xmas' ),
				'lights'  => array( 'label' => __( 'String lights strip', 'festivaat' ), 'file' => 'decor/footer-lights.svg', 'w' => 600, 'h' => 70, 'dh' => 56, 'dy' => 0, 'theme' => 'xmas' ),
				'pine'    => array( 'label' => __( 'Pine garland & baubles', 'festivaat' ), 'file' => 'decor/footer-pine.svg', 'w' => 600, 'h' => 80, 'dh' => 64, 'dy' => -14, 'theme' => 'xmas' ),
				'blossom' => array( 'label' => __( 'Apricot & peach blossom strip (Tết)', 'festivaat' ), 'file' => 'decor/footer-blossom.svg', 'w' => 600, 'h' => 90, 'dh' => 70, 'dy' => -10, 'theme' => 'tet' ),
			),
		);
		/** Lets themes/plugins add images to the library. */
		return apply_filters( 'atdse_presets', $p );
	}

	public static function slot_group( $slot ) {
		if ( 'footer' === $slot ) {
			return 'footer';
		}
		return 0 === strpos( $slot, 'top' ) ? 'corner' : 'bottom';
	}

	/* ------------------------------------------------------------------ *
	 * Options
	 * ------------------------------------------------------------------ */

	public static function defaults() {
		return array(
			// Decorations — each position is independent.
			'top_left_img'        => 'classic',
			'top_left_url'        => '',
			'top_left_width'      => 0,
			'top_left_x'          => 0,
			'top_left_y'          => 0,
			'top_left_flip'       => '2',
			'top_left_device'     => 'desktop',
			'top_right_img'       => 'classic',
			'top_right_url'       => '',
			'top_right_width'     => 0,
			'top_right_x'         => 0,
			'top_right_y'         => 0,
			'top_right_flip'      => '2',
			'top_right_device'    => 'desktop',
			'bottom_left_img'     => 'classic',
			'bottom_left_url'     => '',
			'bottom_left_width'   => 0,
			'bottom_left_x'       => 20,
			'bottom_left_y'       => 20,
			'bottom_left_flip'    => '2',
			'bottom_left_device'  => 'desktop',
			'bottom_right_img'    => 'none',
			'bottom_right_url'    => '',
			'bottom_right_width'  => 0,
			'bottom_right_x'      => 20,
			'bottom_right_y'      => 20,
			'bottom_right_flip'   => '2',
			'bottom_right_device' => 'desktop',
			'footer_img'          => 'classic',
			'footer_url'          => '',
			'footer_width'        => 0, // Footer: height (px), 0 = image default.
			'footer_x'            => 0,
			'footer_y'            => 0, // Extra offset on top of the image default.
			'footer_flip'         => '2',
			'footer_device'       => 'desktop',
			'footer_mode'         => 'repeat',
			'fade_at_end'         => '1',
			'hide_dupes'          => '1', // Hide duplicate effects from old plugins / hand-pasted snippets.
			'saved_at'            => 0,
			// Falling effects: several can be selected at once.
			'effects'            => array( 'snow' ),
			'fx_combine'         => '2',       // 2 = one effect at a time, 1 = allow combining.
			'snow_style'         => 'classic', // classic | real.
			'color'              => '#ffffff',
			// Dark mode while snowing (white snow is hard to see on light sites). Snow ends → site returns to normal.
			'dark_mode'          => 'off',     // off | overlay | invert.
			'dark_opacity'       => 55,        // Overlay darkness in %.
			'dark_color'         => '#0a1428', // Overlay color (night blue).
			'char'               => '*',
			'char_size'          => 18,
			'petal'              => 'mix',
			'leaf'               => 'mix',     // mix | maple | oval.
			'money'              => 'mix',     // mix | coin | bill | lixi.
			'number_snow_mobile' => 40,
			'number_snow_pc'     => 100,
			'speed'              => 100,
			'wind'               => 0,
			'interaction'        => '1',
			'show_on_mobile'     => '1',
			'duration'           => 0,
			'zindex'             => 9999,
			// User experience.
			'toggle_button'      => '1',
			'toggle_scope'       => 'all',
			'toggle_position'    => 'left',
			'toggle_offset'      => 16,
			'respect_reduced'    => '1',
			// Display scope.
			'display_on'         => 'all',
			'exclude_ids'        => '',
			'schedule_enable'    => '2',
			'schedule_from'      => '12-01',
			'schedule_to'        => '01-15',
		);
	}

	public static function effect_keys() {
		return array( 'snow', 'petal', 'leaf', 'money' );
	}

	/**
	 * Migrate older settings to the current structure:
	 * - 1.0.x / 1.1.x: one shared decoration switch → one switch per position.
	 * - ≤ 1.2.x: 'type' (single falling style) → 'effects' (several effects).
	 */
	private static function migrate( array $saved ) {
		if ( ! isset( $saved['effects'] ) && ! isset( $saved['effects_sent'] ) && isset( $saved['type'] ) ) {
			$map                 = array( '0' => array(), '1' => array( 'snow' ), '2' => array( 'snow' ), '3' => array( 'petal' ) );
			$type                = (string) $saved['type'];
			$saved['effects']    = isset( $map[ $type ] ) ? $map[ $type ] : array( 'snow' );
			$saved['snow_style'] = '2' === $type ? 'real' : 'classic';
		}
		unset( $saved['type'] );

		// 1.3.0: a leftover ticked "Snow" box when another effect was chosen → drop snow from the mix.
		if ( ! isset( $saved['fx_combine'] ) && isset( $saved['effects'] ) && is_array( $saved['effects'] )
			&& count( $saved['effects'] ) > 1 && in_array( 'snow', $saved['effects'], true ) ) {
			$saved['effects'] = array_values( array_diff( $saved['effects'], array( 'snow' ) ) );
		}
		if ( ! isset( $saved['fx_combine'] ) && isset( $saved['effects'] ) && is_array( $saved['effects'] ) ) {
			$saved['fx_combine'] = count( $saved['effects'] ) > 1 ? '1' : '2';
		}

		if ( isset( $saved['top_left_img'] ) || ( ! isset( $saved['enable_top_left'] ) && ! isset( $saved['enable_bottom'] ) ) ) {
			return $saved;
		}
		$top    = ! isset( $saved['enable_top_left'] ) || '1' === (string) $saved['enable_top_left'];
		$bottom = ! isset( $saved['enable_bottom'] ) || '1' === (string) $saved['enable_bottom'];

		$saved['top_left_img']    = $top ? 'classic' : 'none';
		$saved['top_right_img']   = $top ? 'classic' : 'none';
		$saved['bottom_left_img'] = $bottom ? 'classic' : 'none';
		$saved['footer_img']      = $bottom ? 'classic' : 'none';
		if ( isset( $saved['tree_left'] ) ) {
			$saved['bottom_left_x'] = (int) $saved['tree_left'];
		}
		unset( $saved['enable_top_left'], $saved['enable_bottom'], $saved['tree_left'] );
		return $saved;
	}

	public static function get( $name = '' ) {
		$saved = get_option( self::OPTION, false );
		if ( false === $saved ) {
			// Not saved yet: reuse the settings of the previous "Snow Falling" release, if any.
			$saved = get_option( self::LEGACY_OPTION, array() );
		}
		$options = wp_parse_args( self::migrate( is_array( $saved ) ? $saved : array() ), self::defaults() );
		if ( '' !== $name ) {
			return isset( $options[ $name ] ) ? $options[ $name ] : '';
		}
		return $options;
	}

	private static function int_range( $in, $key, $min, $max, $fallback ) {
		if ( ! isset( $in[ $key ] ) || ! is_numeric( $in[ $key ] ) ) {
			return $fallback;
		}
		return max( $min, min( $max, (int) $in[ $key ] ) );
	}

	private static function pick( $in, $key, array $allowed, $fallback ) {
		return ( isset( $in[ $key ] ) && in_array( (string) $in[ $key ], $allowed, true ) ) ? (string) $in[ $key ] : $fallback;
	}

	private static function md( $month, $day, $fallback ) {
		$month = (int) $month;
		$day   = (int) $day;
		if ( $month < 1 || $month > 12 || $day < 1 || $day > 31 ) {
			return $fallback;
		}
		return sprintf( '%02d-%02d', $month, $day );
	}

	public static function sanitize( $input ) {
		$d       = self::defaults();
		$in      = self::migrate( is_array( $input ) ? $input : array() );
		$out     = array();
		$presets = self::presets();
		$yn      = array( '1', '2' );

		foreach ( self::SLOTS as $slot ) {
			$allowed = array_merge( array( 'none', 'custom' ), array_map( 'strval', array_keys( $presets[ self::slot_group( $slot ) ] ) ) );
			$out[ $slot . '_img' ]    = self::pick( $in, $slot . '_img', $allowed, $d[ $slot . '_img' ] );
			$out[ $slot . '_url' ]    = isset( $in[ $slot . '_url' ] ) ? esc_url_raw( trim( (string) $in[ $slot . '_url' ] ), array( 'http', 'https' ) ) : '';
			$out[ $slot . '_width' ]  = self::int_range( $in, $slot . '_width', 0, 2000, $d[ $slot . '_width' ] );
			$out[ $slot . '_x' ]      = self::int_range( $in, $slot . '_x', -500, 3000, $d[ $slot . '_x' ] );
			$out[ $slot . '_y' ]      = self::int_range( $in, $slot . '_y', -500, 3000, $d[ $slot . '_y' ] );
			$out[ $slot . '_flip' ]   = self::pick( $in, $slot . '_flip', $yn, $d[ $slot . '_flip' ] );
			$out[ $slot . '_device' ] = self::pick( $in, $slot . '_device', array( 'desktop', 'all' ), $d[ $slot . '_device' ] );
			if ( 'custom' === $out[ $slot . '_img' ] && '' === $out[ $slot . '_url' ] ) {
				$out[ $slot . '_img' ] = 'none';
			}
		}
		$out['footer_mode'] = self::pick( $in, 'footer_mode', array( 'repeat', 'stretch' ), $d['footer_mode'] );

		// Save time: shown by the check tool (#snow-debug) to detect stale cached pages.
		$out['saved_at'] = isset( $in['effects_sent'] ) ? time() : ( isset( $in['saved_at'] ) ? absint( $in['saved_at'] ) : 0 );

		foreach ( array( 'hide_dupes', 'fade_at_end', 'interaction', 'show_on_mobile', 'toggle_button', 'respect_reduced', 'schedule_enable' ) as $key ) {
			$out[ $key ] = self::pick( $in, $key, $yn, $d[ $key ] );
		}

		if ( isset( $in['effects'] ) && is_array( $in['effects'] ) ) {
			$out['effects'] = array_values( array_intersect( self::effect_keys(), array_map( 'strval', $in['effects'] ) ) );
		} elseif ( isset( $in['effects_sent'] ) ) {
			$out['effects'] = array(); // Form submitted with no effect ticked.
		} else {
			$out['effects'] = $d['effects'];
		}
		$out['fx_combine'] = self::pick( $in, 'fx_combine', $yn, count( $out['effects'] ) > 1 ? '1' : $d['fx_combine'] );
		if ( '2' === $out['fx_combine'] && count( $out['effects'] ) > 1 ) {
			$out['effects'] = array_slice( $out['effects'], 0, 1 ); // Single-effect mode: never keep a leftover effect.
		}
		$out['snow_style'] = self::pick( $in, 'snow_style', array( 'classic', 'real' ), $d['snow_style'] );
		$out['dark_mode']  = self::pick( $in, 'dark_mode', array( 'off', 'overlay', 'invert' ), $d['dark_mode'] );
		$out['dark_opacity'] = self::int_range( $in, 'dark_opacity', 10, 85, $d['dark_opacity'] );
		$dark_color        = isset( $in['dark_color'] ) ? sanitize_hex_color( $in['dark_color'] ) : '';
		$out['dark_color'] = $dark_color ? $dark_color : $d['dark_color'];
		$out['leaf']       = self::pick( $in, 'leaf', array( 'mix', 'maple', 'oval' ), $d['leaf'] );
		$out['money']      = self::pick( $in, 'money', array( 'mix', 'coin', 'bill', 'lixi' ), $d['money'] );

		$color        = isset( $in['color'] ) ? sanitize_hex_color( $in['color'] ) : '';
		$out['color'] = $color ? $color : $d['color'];
		$out['char']  = self::pick( $in, 'char', array_map( 'strval', array_keys( self::char_choices() ) ), $d['char'] );
		$out['petal'] = self::pick( $in, 'petal', array( 'mix', 'mai', 'dao' ), $d['petal'] );

		$out['char_size']          = self::int_range( $in, 'char_size', 8, 48, $d['char_size'] );
		$out['number_snow_mobile'] = self::int_range( $in, 'number_snow_mobile', 0, 300, $d['number_snow_mobile'] );
		$out['number_snow_pc']     = self::int_range( $in, 'number_snow_pc', 0, 500, $d['number_snow_pc'] );
		$out['speed']              = self::int_range( $in, 'speed', 20, 300, $d['speed'] );
		$out['wind']               = self::int_range( $in, 'wind', -5, 5, $d['wind'] );
		$out['duration']           = self::int_range( $in, 'duration', 0, 3600, $d['duration'] );
		$out['zindex']             = self::int_range( $in, 'zindex', 1, 2147483000, $d['zindex'] );
		$out['toggle_offset']      = self::int_range( $in, 'toggle_offset', 0, 600, $d['toggle_offset'] );

		$out['toggle_scope']    = self::pick( $in, 'toggle_scope', array( 'all', 'snow' ), $d['toggle_scope'] );
		$out['toggle_position'] = self::pick( $in, 'toggle_position', array( 'left', 'right' ), $d['toggle_position'] );
		$out['display_on']      = self::pick( $in, 'display_on', array( 'all', 'home' ), $d['display_on'] );

		$ids = array();
		if ( ! empty( $in['exclude_ids'] ) ) {
			$ids = array_filter( array_map( 'absint', preg_split( '/[\s,;]+/', (string) $in['exclude_ids'] ) ) );
		}
		$out['exclude_ids'] = implode( ', ', array_unique( $ids ) );

		foreach ( array( 'schedule_from', 'schedule_to' ) as $key ) {
			if ( isset( $in[ $key . '_m' ], $in[ $key . '_d' ] ) ) {
				$out[ $key ] = self::md( $in[ $key . '_m' ], $in[ $key . '_d' ], $d[ $key ] );
			} elseif ( isset( $in[ $key ] ) && preg_match( '/^(\d{2})-(\d{2})$/', (string) $in[ $key ], $m ) ) {
				$out[ $key ] = self::md( $m[1], $m[2], $d[ $key ] );
			} else {
				$out[ $key ] = $d[ $key ];
			}
		}

		return $out;
	}

	public static function char_choices() {
		return array(
			'*' => '*  ' . __( '(classic)', 'festivaat' ),
			'❄' => '❄  ' . __( '(snowflake)', 'festivaat' ),
			'❅' => '❅  ' . __( '(thin snowflake)', 'festivaat' ),
			'•' => '•  ' . __( '(dot)', 'festivaat' ),
		);
	}

	/* ------------------------------------------------------------------ *
	 * Front-end
	 * ------------------------------------------------------------------ */

	private static function in_schedule( $o ) {
		if ( '1' !== $o['schedule_enable'] ) {
			return true;
		}
		$now  = (int) ( function_exists( 'wp_date' ) ? wp_date( 'nd' ) : date_i18n( 'nd' ) );
		$from = (int) str_replace( '-', '', $o['schedule_from'] );
		$to   = (int) str_replace( '-', '', $o['schedule_to'] );
		return ( $from <= $to ) ? ( $now >= $from && $now <= $to ) : ( $now >= $from || $now <= $to );
	}

	private static function is_builder_preview() {
		$keys = array( 'elementor-preview', 'uxb_iframe', 'et_fb', 'fl_builder', 'bricks', 'ct_builder', 'vcv-editable', 'vc_editable', 'brizy-edit-iframe', 'tve' );
		foreach ( $keys as $key ) {
			if ( isset( $_GET[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				return true;
			}
		}
		return false;
	}

	private static function is_preview_request() {
		return isset( $_GET['atdse_preview'] ) && current_user_can( 'manage_options' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}

	/**
	 * Decoration data passed to JS: active positions only.
	 *
	 * @return array[]
	 */
	public static function decor_config( $o ) {
		$presets = self::presets();
		$keys    = array( 'top_left' => 'tl', 'top_right' => 'tr', 'bottom_left' => 'bl', 'bottom_right' => 'br', 'footer' => 'ft' );
		$items   = array();

		foreach ( self::SLOTS as $slot ) {
			$img = $o[ $slot . '_img' ];
			if ( 'none' === $img ) {
				continue;
			}
			$group  = self::slot_group( $slot );
			$right  = in_array( $slot, array( 'top_right', 'bottom_right' ), true );
			$item   = array(
				'k'   => $keys[ $slot ],
				'all' => 'all' === $o[ $slot . '_device' ],
			);
			$flip   = '1' === $o[ $slot . '_flip' ];

			if ( 'custom' === $img ) {
				if ( '' === $o[ $slot . '_url' ] ) {
					continue;
				}
				$item['src'] = $o[ $slot . '_url' ];
				$item['r']   = 0; // JS measures the image ratio.
				$dw          = 'footer' === $slot ? 80 : 180;
				$dh          = 80;
				$dy          = 0;
			} else {
				if ( ! isset( $presets[ $group ][ $img ] ) ) {
					continue;
				}
				$p    = $presets[ $group ][ $img ];
				$file = ( $right && ! empty( $p['right'] ) ) ? $p['right'] : $p['file'];
				if ( $right && empty( $p['right'] ) && empty( $p['noflip'] ) ) {
					$flip = ! $flip; // One-sided image: mirror it on the right side for symmetry.
				}
				$item['src'] = self::url( 'assets/images/' . $file );
				if ( ! empty( $p['webp'] ) ) {
					$item['webp'] = self::url( 'assets/images/' . preg_replace( '/\.png$/', '.webp', $file ) );
				}
				$item['r'] = round( $p['h'] / $p['w'], 4 );
				$dw        = isset( $p['dw'] ) ? $p['dw'] : $p['w'];
				$dh        = isset( $p['dh'] ) ? $p['dh'] : $p['h'];
				$dy        = isset( $p['dy'] ) ? $p['dy'] : 0;
			}

			$size = (int) $o[ $slot . '_width' ];
			if ( 'footer' === $slot ) {
				$item['h']      = $size > 0 ? $size : $dh;
				$item['y']      = $dy + (int) $o['footer_y'];
				$item['repeat'] = 'repeat' === $o['footer_mode'];
			} else {
				$item['w']    = $size > 0 ? $size : $dw;
				$item['x']    = (int) $o[ $slot . '_x' ];
				$item['y']    = (int) $o[ $slot . '_y' ];
				$item['flip'] = $flip;
			}
			$items[] = $item;
		}
		return $items;
	}

	private static function should_load( $o, $decor ) {
		$has_snow = ! empty( $o['effects'] ) && ( (int) $o['number_snow_pc'] > 0 || (int) $o['number_snow_mobile'] > 0 );
		$has_any  = $has_snow || ! empty( $decor );
		$load     = $has_any;

		if ( $load && ( is_feed() || is_embed() || is_customize_preview() || self::is_builder_preview() ) ) {
			$load = false;
		}
		if ( $load && function_exists( 'amp_is_request' ) && amp_is_request() ) {
			$load = false;
		}
		if ( $load && 'home' === $o['display_on'] && ! is_front_page() ) {
			$load = false;
		}
		if ( $load && '' !== $o['exclude_ids'] && is_singular() ) {
			$ids  = array_map( 'absint', explode( ',', $o['exclude_ids'] ) );
			$load = ! in_array( (int) get_queried_object_id(), $ids, true );
		}
		if ( $load && ! self::in_schedule( $o ) ) {
			$load = false;
		}
		if ( $has_any && self::is_preview_request() ) {
			$load = true;
		}

		/**
		 * Lets themes/plugins decide whether the effects load on the current page.
		 *
		 * @param bool  $load
		 * @param array $o Current settings.
		 */
		return (bool) apply_filters( 'atdse_should_load', $load, $o );
	}

	public static function enqueue_front() {
		// Re-sanitize on read: safe even with old data or values edited directly in the DB.
		$o     = self::sanitize( self::get() );
		$decor = self::decor_config( $o );
		if ( ! self::should_load( $o, $decor ) ) {
			return;
		}

		$suffix = ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ? '' : '.min';
		$path   = 'assets/js/snow' . $suffix . '.js';
		if ( ! file_exists( plugin_dir_path( self::$file ) . $path ) ) {
			$path = 'assets/js/snow.js';
		}

		// Footer + defer: never blocks rendering, no impact on LCP/FCP.
		wp_register_script(
			self::HANDLE,
			self::url( $path ),
			array(),
			self::VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		$cfg = array(
			'fx'          => array_values( $o['effects'] ),
			'snowStyle'   => $o['snow_style'],
			'dark'        => in_array( 'snow', $o['effects'], true ) && 'off' !== $o['dark_mode']
				? array( 'mode' => $o['dark_mode'], 'op' => (int) $o['dark_opacity'] / 100, 'color' => $o['dark_color'] )
				: null,
			'color'       => $o['color'],
			'char'        => $o['char'],
			'charSize'    => (int) $o['char_size'],
			'petal'       => $o['petal'],
			'leaf'        => $o['leaf'],
			'money'       => $o['money'],
			'countPc'     => (int) $o['number_snow_pc'],
			'countMobile' => (int) $o['number_snow_mobile'],
			'speed'       => (int) $o['speed'] / 100,
			'wind'        => (int) $o['wind'],
			'interaction' => '1' === $o['interaction'],
			'mobile'      => '1' === $o['show_on_mobile'],
			'duration'    => (int) $o['duration'],
			'zIndex'      => (int) $o['zindex'],
			'decor'       => $decor,
			'fadeEnd'     => '1' === $o['fade_at_end'],
			'hideDupes'   => '1' === $o['hide_dupes'],
			'ver'         => self::VERSION,
			'rev'         => (int) $o['saved_at'],
			'toggle'      => '1' === $o['toggle_button'],
			'toggleScope' => $o['toggle_scope'],
			'togglePos'   => $o['toggle_position'],
			'toggleOff'   => (int) $o['toggle_offset'],
			'reduced'     => '1' === $o['respect_reduced'],
			'schedule'    => '1' === $o['schedule_enable'] ? array( (int) str_replace( '-', '', $o['schedule_from'] ), (int) str_replace( '-', '', $o['schedule_to'] ) ) : null,
			'preview'     => self::is_preview_request(),
			'i18n'        => array(
				'off' => __( 'Turn effects off', 'festivaat' ),
				'on'  => __( 'Turn effects on', 'festivaat' ),
			),
		);
		// Texts of the #snow-debug panel: JS has English defaults, so only send them for other languages.
		$locale = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();
		if ( 0 !== strpos( $locale, 'en' ) ) {
			$cfg['locale']      = str_replace( '_', '-', $locale );
			$cfg['i18n']['dbg'] = self::debug_i18n();
		}

		/** @param array $cfg Settings passed to JS. */
		$cfg = apply_filters( 'atdse_config', $cfg, $o );

		wp_add_inline_script( self::HANDLE, 'window.atdseConfig=' . wp_json_encode( $cfg ) . ';', 'before' );

		if ( '1' === $o['hide_dupes'] ) {
			// Hide known duplicate effects right away (no JS needed): old 1.0.x snow plugins and
			// hand-pasted "falling leaves" snippets (#ld1-effects-canvas). Their decorations are hidden too.
			wp_register_style( self::HANDLE . '-dupes', false, array(), self::VERSION );
			wp_enqueue_style( self::HANDLE . '-dupes' );
			wp_add_inline_style( self::HANDLE . '-dupes', self::dupe_css() );
		}
		wp_enqueue_script( self::HANDLE );
	}

	/** Translations for the front-end check panel (#snow-debug). Keys match the JS defaults. */
	public static function debug_i18n() {
		return array(
			'title'     => __( 'Effects check — FestivaAT', 'festivaat' ),
			'none'      => __( 'none', 'festivaat' ),
			'hidden'    => __( '(hidden)', 'festivaat' ),
			'fullCv'    => __( '— full-screen canvas', 'festivaat' ),
			'inline'    => __( 'hand-pasted <script>:', 'festivaat' ),
			'unknown'   => __( 'unknown (old version)', 'festivaat' ),
			'notRun'    => __( 'not running', 'festivaat' ),
			/* translators: 1: JS file version, 2: version found in the page HTML */
			'vMismatch' => __( '⚠ The JS file (%1$s) differs from the version in the HTML (%2$s) → the page or the JS is cached. Please clear the cache.', 'festivaat' ),
			/* translators: %s: date and time the settings were saved */
			'hasSnow'   => __( '⚠ The settings IN THIS PAGE include Snow (saved at %s). If you picked another effect and saved AFTER this time → the page is cached (cache plugin / hosting / Cloudflare). Please clear the cache.', 'festivaat' ),
			'foreign'   => __( '⚠ This plugin does NOT draw snow on this page. The extra effect comes from another source (listed below) — disable that plugin/snippet, or turn on “Hide duplicate effects”.', 'festivaat' ),
			'ok'        => __( '✔ This plugin does not draw snow on this page and no other effect was found.', 'festivaat' ),
			'rVer'      => __( 'Plugin version (HTML / JS)', 'festivaat' ),
			'rSaved'    => __( 'Settings saved at', 'festivaat' ),
			'rFx'       => __( 'Effects in settings', 'festivaat' ),
			'rRun'      => __( 'Actually running', 'festivaat' ),
			'rOther'    => __( 'OTHER effects on page', 'festivaat' ),
			'snowWord'  => __( 'snow', 'festivaat' ),
			'real'      => __( 'realistic', 'festivaat' ),
			'classic'   => __( 'classic', 'festivaat' ),
			'close'     => __( 'Close', 'festivaat' ),
			'fx'        => self::effect_labels(),
		);
	}

	/** Known duplicate effects (selectors). */
	public static function dupe_selectors() {
		return apply_filters(
			'atdse_dupe_selectors',
			array(
				'.snow-canvas',                                  // Old 1.0.x snow plugins – style 2.
				'div[id^="dot"][style*="pointer-events"]',      // Old 1.0.x snow plugins – style 1.
				'#ard-snow', '#ard-snow-btn',                    // Previous "Snow Falling" release still active.
				'#mery_christmas_left', '#mery_christmas_right', '#e_itexpress_footer', '#e_itexpress_bottom_left',
				'#ld1-effects-canvas',                           // Hand-pasted "falling leaves" snippet.
			)
		);
	}

	public static function dupe_css() {
		return implode( ',', self::dupe_selectors() ) . '{display:none!important}';
	}

	public static function effect_labels() {
		return array(
			'snow'  => __( 'Snow', 'festivaat' ),
			'petal' => __( 'Apricot & peach blossoms', 'festivaat' ),
			'leaf'  => __( 'Autumn leaves', 'festivaat' ),
			'money' => __( 'Money, coins, lucky envelopes', 'festivaat' ),
		);
	}

	/** Front-end admin bar: tells administrators exactly which effects are on. */
	public static function admin_bar( $bar ) {
		if ( is_admin() || ! current_user_can( 'manage_options' ) || ! is_object( $bar ) ) {
			return;
		}
		$o      = self::sanitize( self::get() );
		$labels = self::effect_labels();
		$names  = array();
		foreach ( $o['effects'] as $fx ) {
			$names[] = $labels[ $fx ];
		}
		$title = $names
			/* translators: %s: effect names */
			? sprintf( __( 'Effects: %s', 'festivaat' ), implode( ' + ', $names ) )
			: __( 'Falling effects: off', 'festivaat' );
		$bar->add_node(
			array(
				'id'    => 'atdse',
				'title' => '❄ ' . esc_html( $title ),
				'href'  => admin_url( 'options-general.php?page=' . self::PAGE_SLUG ),
			)
		);
	}

	/**
	 * Clear the page cache of popular cache plugins after saving settings.
	 * The effect settings live in the page HTML, so without purging visitors would keep seeing the old ones.
	 */
	public static function purge_page_cache() {
		static $done = false;
		if ( $done ) {
			return;
		}
		$done   = true;
		$purged = array();

		if ( function_exists( 'rocket_clean_domain' ) ) {
			rocket_clean_domain();
			if ( function_exists( 'rocket_clean_minify' ) ) {
				rocket_clean_minify();
			}
			$purged[] = 'WP Rocket';
		}
		if ( defined( 'LSCWP_V' ) || has_action( 'litespeed_purge_all' ) ) {
			do_action( 'litespeed_purge_all' );
			$purged[] = 'LiteSpeed Cache';
		}
		if ( function_exists( 'w3tc_flush_all' ) ) {
			w3tc_flush_all();
			$purged[] = 'W3 Total Cache';
		}
		if ( function_exists( 'wp_cache_clear_cache' ) ) {
			wp_cache_clear_cache();
			$purged[] = 'WP Super Cache';
		}
		if ( class_exists( 'WpFastestCache' ) ) {
			do_action( 'wpfc_clear_all_cache' );
			$purged[] = 'WP Fastest Cache';
		}
		if ( function_exists( 'sg_cachepress_purge_cache' ) ) {
			sg_cachepress_purge_cache();
			$purged[] = 'SiteGround Optimizer';
		}
		if ( class_exists( 'autoptimizeCache' ) && method_exists( 'autoptimizeCache', 'clearall' ) ) {
			autoptimizeCache::clearall();
			$purged[] = 'Autoptimize';
		}
		if ( function_exists( 'wpo_cache_flush' ) ) {
			wpo_cache_flush();
			$purged[] = 'WP-Optimize';
		}
		if ( class_exists( 'Cache_Enabler' ) ) {
			do_action( 'cache_enabler_clear_complete_cache' );
			$purged[] = 'Cache Enabler';
		}
		foreach ( array(
			'breeze_clear_all_cache'      => 'Breeze',
			'wphb_clear_page_cache'       => 'Hummingbird',
			'rt_nginx_helper_purge_all'   => 'Nginx Helper',
			'flying_press_purge_everything' => 'FlyingPress',
		) as $hook => $name ) {
			if ( has_action( $hook ) ) {
				do_action( $hook );
				$purged[] = $name;
			}
		}

		if ( function_exists( 'add_settings_error' ) ) {
			$msg = $purged
				/* translators: %s: cache plugin names */
				? sprintf( __( 'Page cache cleared automatically for: %s — visitors will see the new effects right away.', 'festivaat' ), implode( ', ', $purged ) )
				: __( 'If your site uses a server/CDN cache (Cloudflare, hosting cache…), clear it so visitors see the new settings.', 'festivaat' );
			add_settings_error( self::OPTION, 'atdse_cache', $msg, $purged ? 'updated' : 'info' );
		}
	}

	/** WP < 6.3 does not support 'strategy' → add defer manually. */
	public static function script_tag( $tag, $handle ) {
		if ( self::HANDLE !== $handle ) {
			return $tag;
		}
		if ( false === strpos( $tag, ' defer' ) ) {
			$tag = str_replace( ' src=', ' defer src=', $tag );
		}
		return $tag;
	}
}

ATDSE_Plugin::init( __FILE__ );

endif;

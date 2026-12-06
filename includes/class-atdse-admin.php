<?php
/**
 * Settings page: Settings → FestivaAT.
 *
 * @package FestivaAT
 */
defined( 'ABSPATH' ) || exit;

final class ATDSE_Admin {

	const PAYPAL_URL = 'https://www.paypal.com/paypalme/tranphuocan';
	const BMC_URL    = 'https://buymeacoffee.com/antrandigital';
	const MOMO_URL   = 'https://me.momo.vn/x3IWu4UgFOi4sbFVT7tP';
	const AUTHOR_URL = 'https://antrandigital.com/';

	public static function init() {
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
		add_action( 'admin_menu', array( __CLASS__, 'admin_menu' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( ATDSE_Plugin::$file ), array( __CLASS__, 'action_links' ) );
		add_filter( 'plugin_row_meta', array( __CLASS__, 'row_meta' ), 10, 2 );
	}

	public static function register_settings() {
		register_setting(
			'atdse-options-group',
			ATDSE_Plugin::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( 'ATDSE_Plugin', 'sanitize' ),
			)
		);
	}

	public static function admin_menu() {
		add_options_page(
			__( 'FestivaAT', 'festivaat' ),
			__( 'FestivaAT', 'festivaat' ),
			'manage_options',
			ATDSE_Plugin::PAGE_SLUG,
			array( __CLASS__, 'render' )
		);
	}

	public static function action_links( $links ) {
		$url = admin_url( 'options-general.php?page=' . ATDSE_Plugin::PAGE_SLUG );
		array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'festivaat' ) . '</a>' );
		return $links;
	}

	/** Donate links under the plugin description on the Plugins screen. */
	public static function row_meta( $links, $file ) {
		if ( plugin_basename( ATDSE_Plugin::$file ) === $file ) {
			$links[] = '<a href="' . esc_url( self::PAYPAL_URL ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Donate via PayPal', 'festivaat' ) . '</a>';
			$links[] = '<a href="' . esc_url( self::BMC_URL ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Buy me a coffee', 'festivaat' ) . '</a>';
			$links[] = '<a href="' . esc_url( self::MOMO_URL ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Donate via MoMo', 'festivaat' ) . '</a>';
		}
		return $links;
	}

	public static function enqueue( $hook ) {
		if ( 'settings_page_' . ATDSE_Plugin::PAGE_SLUG !== $hook ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_style( 'atdse-admin', ATDSE_Plugin::url( 'assets/admin/admin.css' ), array(), ATDSE_Plugin::VERSION );
		wp_enqueue_script( 'atdse-admin', ATDSE_Plugin::url( 'assets/admin/admin.js' ), array( 'jquery', 'wp-color-picker' ), ATDSE_Plugin::VERSION, true );
		wp_localize_script(
			'atdse-admin',
			'atdseAdmin',
			array(
				'pick'    => __( 'Choose a decoration image', 'festivaat' ),
				'use'     => __( 'Use this image', 'festivaat' ),
				'applied'  => __( 'Theme preset applied. Remember to click “Save Changes”.', 'festivaat' ),
				'opt'      => ATDSE_Plugin::OPTION,
				'off'      => __( 'Off', 'festivaat' ),
				'on'       => __( 'On', 'festivaat' ),
				'fx'       => ATDSE_Plugin::effect_labels(),
				/* translators: %s: effect names, e.g. "Snow + Autumn leaves" */
				'active'   => __( 'Active: %s', 'festivaat' ),
				'fxOff'    => __( 'Falling effects: OFF (decorations only)', 'festivaat' ),
				/* translators: 1: effects summary, 2: number of active decoration positions */
				'willSave' => __( 'Will save → %1$s · Decorations: %2$s/5 positions on.', 'festivaat' ),
			)
		);
	}

	/* ------------------------------------------------------------------ *
	 * Helpers
	 * ------------------------------------------------------------------ */

	private static function name( $key ) {
		return ATDSE_Plugin::OPTION . '[' . $key . ']';
	}

	private static function yes_no( $key, $value ) {
		printf(
			'<label class="atdse-inline"><input type="radio" value="1" name="%1$s" %2$s/> %3$s</label><label class="atdse-inline"><input type="radio" value="2" name="%1$s" %4$s/> %5$s</label>',
			esc_attr( self::name( $key ) ),
			checked( $value, '1', false ),
			esc_html__( 'Yes', 'festivaat' ),
			checked( $value, '2', false ),
			esc_html__( 'No', 'festivaat' )
		);
	}

	private static function number( $key, $value, $min, $max, $suffix = 'px', $step = 1 ) {
		printf(
			'<input type="number" class="small-text" min="%1$d" max="%2$d" step="%3$s" name="%4$s" value="%5$d"> %6$s',
			(int) $min,
			(int) $max,
			esc_attr( $step ),
			esc_attr( self::name( $key ) ),
			(int) $value,
			esc_html( $suffix )
		);
	}

	private static function md_select( $key, $value ) {
		list( $m, $d ) = array_map( 'intval', explode( '-', $value ) );
		echo '<select name="' . esc_attr( self::name( $key . '_d' ) ) . '">';
		for ( $i = 1; $i <= 31; $i++ ) {
			echo '<option value="' . (int) $i . '"' . selected( $d, $i, false ) . '>' . (int) $i . '</option>';
		}
		echo '</select> / <select name="' . esc_attr( self::name( $key . '_m' ) ) . '">';
		for ( $i = 1; $i <= 12; $i++ ) {
			/* translators: %d: month number */
			echo '<option value="' . (int) $i . '"' . selected( $m, $i, false ) . '>' . esc_html( sprintf( __( 'Month %d', 'festivaat' ), $i ) ) . '</option>';
		}
		echo '</select>';
	}

	/** Quick theme presets: pre-fill choices for every position. */
	private static function themes() {
		return array(
			'xmas-classic' => array(
				'label'  => __( '🎄 Classic Christmas', 'festivaat' ),
				'values' => array( 'fx_combine' => '2', 'effects' => array( 'snow' ), 'snow_style' => 'classic', 'top_left_img' => 'classic', 'top_right_img' => 'classic', 'bottom_left_img' => 'classic', 'bottom_right_img' => 'none', 'footer_img' => 'classic' ),
			),
			'xmas-modern'  => array(
				'label'  => __( '✨ Sparkling Christmas', 'festivaat' ),
				'values' => array( 'fx_combine' => '2', 'effects' => array( 'snow' ), 'snow_style' => 'real', 'top_left_img' => 'lights', 'top_right_img' => 'lights', 'bottom_left_img' => 'snowman', 'bottom_right_img' => 'gifts', 'footer_img' => 'snow' ),
			),
			'xmas-warm'    => array(
				'label'  => __( '🔔 Cozy Christmas', 'festivaat' ),
				'values' => array( 'fx_combine' => '2', 'effects' => array( 'snow' ), 'snow_style' => 'real', 'top_left_img' => 'pine', 'top_right_img' => 'bells', 'bottom_left_img' => 'tree', 'bottom_right_img' => 'none', 'footer_img' => 'pine' ),
			),
			'tet'          => array(
				'label'  => __( '🧧 Lunar New Year (Tết)', 'festivaat' ),
				'values' => array( 'fx_combine' => '1', 'effects' => array( 'petal', 'money' ), 'petal' => 'mix', 'money' => 'lixi', 'number_snow_pc' => 60, 'number_snow_mobile' => 24, 'top_left_img' => 'mai', 'top_right_img' => 'lantern', 'bottom_left_img' => 'lixi', 'bottom_right_img' => 'none', 'footer_img' => 'blossom', 'schedule_from' => '01-20', 'schedule_to' => '02-28' ),
			),
			'autumn'       => array(
				'label'  => __( '🍂 Autumn', 'festivaat' ),
				'values' => array( 'fx_combine' => '2', 'effects' => array( 'leaf' ), 'leaf' => 'mix', 'number_snow_pc' => 45, 'number_snow_mobile' => 18, 'top_left_img' => 'none', 'top_right_img' => 'none', 'bottom_left_img' => 'none', 'bottom_right_img' => 'none', 'footer_img' => 'none' ),
			),
			'fortune'      => array(
				'label'  => __( '💰 Fortune / Grand opening', 'festivaat' ),
				'values' => array( 'fx_combine' => '2', 'effects' => array( 'money' ), 'money' => 'mix', 'number_snow_pc' => 45, 'number_snow_mobile' => 18, 'top_left_img' => 'lantern', 'top_right_img' => 'lantern', 'bottom_left_img' => 'none', 'bottom_right_img' => 'none', 'footer_img' => 'none' ),
			),
			'minimal'      => array(
				'label'  => __( '✕ Remove all decorations', 'festivaat' ),
				'values' => array( 'top_left_img' => 'none', 'top_right_img' => 'none', 'bottom_left_img' => 'none', 'bottom_right_img' => 'none', 'footer_img' => 'none' ),
			),
		);
	}

	private static function slot_labels() {
		return array(
			'top_left'     => __( 'Top left corner', 'festivaat' ),
			'top_right'    => __( 'Top right corner', 'festivaat' ),
			'bottom_left'  => __( 'Bottom left corner', 'festivaat' ),
			'bottom_right' => __( 'Bottom right corner', 'festivaat' ),
			'footer'       => __( 'Footer banner (full screen width)', 'festivaat' ),
		);
	}

	private static function render_slot( $slot, $label, $o ) {
		$presets = ATDSE_Plugin::presets();
		$group   = ATDSE_Plugin::slot_group( $slot );
		$right   = in_array( $slot, array( 'top_right', 'bottom_right' ), true );
		$current = $o[ $slot . '_img' ];
		$img     = ATDSE_Plugin::url( 'assets/images/' );
		$is_ft   = 'footer' === $slot;
		?>
		<div class="atdse-slot" data-slot="<?php echo esc_attr( $slot ); ?>">
			<h3><?php echo esc_html( $label ); ?> <span class="atdse-slot-state"></span></h3>
			<div class="atdse-picks atdse-picks-<?php echo esc_attr( $group ); ?>">
				<label class="atdse-pick">
					<input type="radio" name="<?php echo esc_attr( self::name( $slot . '_img' ) ); ?>" value="none" <?php checked( $current, 'none' ); ?>>
					<span class="atdse-thumb atdse-thumb-none"><?php esc_html_e( 'None', 'festivaat' ); ?></span>
				</label>
				<?php
				foreach ( $presets[ $group ] as $key => $p ) :
					$file = ( $right && ! empty( $p['right'] ) ) ? $p['right'] : $p['file'];
					$flip = $right && empty( $p['right'] ) && empty( $p['noflip'] );
					?>
					<label class="atdse-pick" title="<?php echo esc_attr( $p['label'] ); ?>">
						<input type="radio" name="<?php echo esc_attr( self::name( $slot . '_img' ) ); ?>" value="<?php echo esc_attr( $key ); ?>" <?php checked( $current, (string) $key ); ?>>
						<span class="atdse-thumb<?php echo $flip ? ' is-flip' : ''; ?><?php echo isset( $p['theme'] ) ? ' t-' . esc_attr( $p['theme'] ) : ''; ?>" style="background-image:url('<?php echo esc_url( 0 === strpos( $file, 'http' ) ? $file : $img . $file ); ?>')"></span>
						<span class="atdse-cap"><?php echo esc_html( $p['label'] ); ?></span>
					</label>
				<?php endforeach; ?>
				<label class="atdse-pick">
					<input type="radio" name="<?php echo esc_attr( self::name( $slot . '_img' ) ); ?>" value="custom" <?php checked( $current, 'custom' ); ?>>
					<span class="atdse-thumb atdse-thumb-custom"<?php echo $o[ $slot . '_url' ] ? ' style="background-image:url(\'' . esc_url( $o[ $slot . '_url' ] ) . '\')"' : ''; ?>><b>+</b></span>
					<span class="atdse-cap"><?php esc_html_e( 'Your image', 'festivaat' ); ?></span>
				</label>
			</div>

			<div class="atdse-custom">
				<input type="url" class="regular-text atdse-url" placeholder="https://…/anh-trang-tri.png" name="<?php echo esc_attr( self::name( $slot . '_url' ) ); ?>" value="<?php echo esc_attr( $o[ $slot . '_url' ] ); ?>">
				<button type="button" class="button atdse-media"><?php esc_html_e( 'Choose from Media Library', 'festivaat' ); ?></button>
				<p class="description"><?php esc_html_e( 'Use a PNG/WebP/SVG with a transparent background, under 100KB.', 'festivaat' ); ?></p>
			</div>

			<details class="atdse-adv">
				<summary><?php esc_html_e( 'Size & position', 'festivaat' ); ?></summary>
				<div class="atdse-fields">
					<?php if ( $is_ft ) : ?>
						<label><?php esc_html_e( 'Height', 'festivaat' ); ?> <?php self::number( 'footer_width', $o['footer_width'], 0, 600 ); ?></label>
						<label><?php esc_html_e( 'Move up/down', 'festivaat' ); ?> <?php self::number( 'footer_y', $o['footer_y'], -300, 300 ); ?></label>
						<label><?php esc_html_e( 'Display mode', 'festivaat' ); ?>
							<select name="<?php echo esc_attr( self::name( 'footer_mode' ) ); ?>">
								<option value="repeat" <?php selected( $o['footer_mode'], 'repeat' ); ?>><?php esc_html_e( 'Repeat horizontally', 'festivaat' ); ?></option>
								<option value="stretch" <?php selected( $o['footer_mode'], 'stretch' ); ?>><?php esc_html_e( 'Stretch to full width', 'festivaat' ); ?></option>
							</select>
						</label>
					<?php else : ?>
						<label><?php esc_html_e( 'Width', 'festivaat' ); ?> <?php self::number( $slot . '_width', $o[ $slot . '_width' ], 0, 2000 ); ?></label>
						<label><?php echo $right ? esc_html__( 'Offset from right', 'festivaat' ) : esc_html__( 'Offset from left', 'festivaat' ); ?> <?php self::number( $slot . '_x', $o[ $slot . '_x' ], -500, 3000 ); ?></label>
						<label><?php echo 0 === strpos( $slot, 'top' ) ? esc_html__( 'Offset from top', 'festivaat' ) : esc_html__( 'Offset from bottom', 'festivaat' ); ?> <?php self::number( $slot . '_y', $o[ $slot . '_y' ], -500, 3000 ); ?></label>
						<label><input type="checkbox" class="atdse-flip" data-target="<?php echo esc_attr( self::name( $slot . '_flip' ) ); ?>" <?php checked( $o[ $slot . '_flip' ], '1' ); ?>> <?php esc_html_e( 'Flip horizontally', 'festivaat' ); ?></label>
						<input type="hidden" name="<?php echo esc_attr( self::name( $slot . '_flip' ) ); ?>" value="<?php echo esc_attr( $o[ $slot . '_flip' ] ); ?>">
					<?php endif; ?>
					<label><?php esc_html_e( 'Show on', 'festivaat' ); ?>
						<select name="<?php echo esc_attr( self::name( $slot . '_device' ) ); ?>">
							<option value="desktop" <?php selected( $o[ $slot . '_device' ], 'desktop' ); ?>><?php esc_html_e( 'Desktop only (≥ 992px)', 'festivaat' ); ?></option>
							<option value="all" <?php selected( $o[ $slot . '_device' ], 'all' ); ?>><?php esc_html_e( 'All devices (60% size on phones)', 'festivaat' ); ?></option>
						</select>
					</label>
				</div>
				<p class="description"><?php esc_html_e( 'Size 0 = use the image default size.', 'festivaat' ); ?></p>
			</details>
		</div>
		<?php
	}

	/** Find other active sources of falling effects (old snow plugins, other effect plugins). */
	private static function conflicts() {
		$found = array();
		if ( class_exists( 'ARD_Snow' ) ) {
			$found[] = __( 'The previous “Snow Falling” plugin is still active. FestivaAT replaces it and already reuses its settings — please deactivate and delete “Snow Falling”.', 'festivaat' );
		}
		if ( function_exists( 'devvn_snow_type_1' ) ) {
			$file = '';
			try {
				$rf   = new ReflectionFunction( 'devvn_snow_type_1' );
				$file = str_replace( wp_normalize_path( WP_PLUGIN_DIR ) . '/', '', wp_normalize_path( $rf->getFileName() ) );
			} catch ( Exception $e ) { // phpcs:ignore Generic.CodeAnalysis.EmptyStatement.DetectedCatch
			}
			$found[] = sprintf(
				/* translators: %s: plugin file */
				__( 'An OLD snow plugin (1.0.x) is still active: %s — it always shows snow and cannot be turned off. Please deactivate and delete it.', 'festivaat' ),
				$file ? $file : 'devvn_snow_type_1()'
			);
		}
		$self = plugin_basename( ATDSE_Plugin::$file );
		foreach ( (array) get_option( 'active_plugins', array() ) as $plugin ) {
			if ( $plugin !== $self && preg_match( '/snow|tuyet|flake|falling|christmas|noel|xmas|petal|sakura|leaves/i', $plugin ) ) {
				/* translators: %s: plugin file */
				$found[] = sprintf( __( 'Another effects plugin is active: %s', 'festivaat' ), $plugin );
			}
		}
		return array_unique( $found );
	}

	/* ------------------------------------------------------------------ *
	 * Page
	 * ------------------------------------------------------------------ */

	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$o   = ATDSE_Plugin::get();
		$img = ATDSE_Plugin::url( 'assets/images/' );
		?>
		<div class="wrap atdse-wrap">
			<div class="atdse-header">
				<h1>
					<?php esc_html_e( 'FestivaAT', 'festivaat' ); ?>
					<span class="atdse-ver">v<?php echo esc_html( ATDSE_Plugin::VERSION ); ?></span>
				</h1>
				<p class="atdse-byline">
					<?php
					printf(
						/* translators: %s: author name with link */
						esc_html__( 'by %s', 'festivaat' ),
						'<a href="' . esc_url( self::AUTHOR_URL ) . '" target="_blank" rel="noopener">An Tran Digital</a>'
					);
					?>
					<a class="atdse-heart" href="#atdse-donate">♥ <?php esc_html_e( 'Support this plugin', 'festivaat' ); ?></a>
				</p>
			</div>

			<?php foreach ( self::conflicts() as $msg ) : ?>
				<div class="notice notice-error inline"><p><strong>⚠ <?php echo esc_html( $msg ); ?></strong></p></div>
			<?php endforeach; ?>

			<div class="atdse-top">
				<a class="button button-secondary" target="_blank" rel="noopener" href="<?php echo esc_url( add_query_arg( 'atdse_preview', '1', home_url( '/' ) ) ); ?>"><?php esc_html_e( 'Preview on website ↗', 'festivaat' ); ?></a>
				<a class="button" target="_blank" rel="noopener" href="<?php echo esc_url( home_url( '/' ) . '#snow-debug' ); ?>"><?php esc_html_e( 'Check home page (#snow-debug) ↗', 'festivaat' ); ?></a>
				<span class="description"><?php esc_html_e( 'Save before previewing. Open “Check” in a private window to see exactly what visitors see (with cache).', 'festivaat' ); ?></span>
			</div>
			<?php if ( ! empty( $o['saved_at'] ) ) : ?>
				<p class="description">
					<?php
					/* translators: %s: date time */
					printf( esc_html__( 'Last saved: %s. The check panel on your site must show this exact time — if it shows an older time, the page is cached.', 'festivaat' ), '<strong>' . esc_html( wp_date( 'H:i d/m/Y', (int) $o['saved_at'] ) ) . '</strong>' );
					?>
				</p>
			<?php endif; ?>

			<div class="atdse-box atdse-themes">
				<h2><?php esc_html_e( 'Quick theme presets', 'festivaat' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Click a preset to pre-fill every position, then fine-tune each position as you like.', 'festivaat' ); ?></p>
				<p>
					<?php foreach ( self::themes() as $key => $t ) : ?>
						<button type="button" class="button atdse-theme" data-values="<?php echo esc_attr( wp_json_encode( $t['values'] ) ); ?>"><?php echo esc_html( $t['label'] ); ?></button>
					<?php endforeach; ?>
					<span class="atdse-theme-msg" aria-live="polite"></span>
				</p>
			</div>

			<form method="post" action="options.php">
				<?php settings_fields( 'atdse-options-group' ); ?>

				<div class="atdse-box">
					<h2><?php esc_html_e( '1. Falling effects', 'festivaat' ); ?></h2>
					<table class="form-table" role="presentation"><tbody>
						<tr>
							<th scope="row"><?php esc_html_e( 'Effects', 'festivaat' ); ?><p class="description" style="font-weight:400"><?php esc_html_e( 'Pick one or more', 'festivaat' ); ?></p></th>
							<td class="atdse-types">
								<input type="hidden" name="<?php echo esc_attr( self::name( 'effects_sent' ) ); ?>" value="1">
								<p class="atdse-combine" style="flex-basis:100%;margin:0 0 4px">
									<label><input type="checkbox" class="atdse-flip" data-target="<?php echo esc_attr( self::name( 'fx_combine' ) ); ?>" <?php checked( $o['fx_combine'], '1' ); ?>> <?php esc_html_e( 'Combine several effects at once', 'festivaat' ); ?></label>
									<input type="hidden" name="<?php echo esc_attr( self::name( 'fx_combine' ) ); ?>" value="<?php echo esc_attr( $o['fx_combine'] ); ?>">
									<span class="description"><?php esc_html_e( '(off: only the effect you click will run)', 'festivaat' ); ?></span>
								</p>
								<?php
								$fx = array(
									'snow'  => array( 'snow-2.png', __( 'Falling snow', 'festivaat' ) ),
									'petal' => array( 'snow-3.png', __( 'Falling blossoms', 'festivaat' ) ),
									'leaf'  => array( 'fx-leaf.png', __( 'Falling autumn leaves', 'festivaat' ) ),
									'money' => array( 'fx-money.png', __( 'Coins, money, lucky envelopes', 'festivaat' ) ),
								);
								foreach ( $fx as $val => $t ) :
									?>
									<label class="atdse-pick atdse-check">
										<input type="checkbox" name="<?php echo esc_attr( self::name( 'effects' ) ); ?>[]" value="<?php echo esc_attr( $val ); ?>" <?php checked( in_array( $val, (array) $o['effects'], true ) ); ?>>
										<img class="atdse-thumb" src="<?php echo esc_url( $img . $t[0] ); ?>" alt="">
										<span class="atdse-cap"><?php echo esc_html( $t[1] ); ?></span>
									</label>
								<?php endforeach; ?>
								<p class="atdse-fx-summary" style="flex-basis:100%" aria-live="polite"></p>
								<p class="description" style="flex-basis:100%"><?php esc_html_e( 'Click the selected effect again to turn falling effects off completely (decorations only). When combining, the total amount is split evenly between effects.', 'festivaat' ); ?></p>
							</td>
						</tr>
						<tr data-fx="snow">
							<th scope="row"><?php esc_html_e( 'Snow style', 'festivaat' ); ?></th>
							<td>
								<label class="atdse-inline"><input type="radio" name="<?php echo esc_attr( self::name( 'snow_style' ) ); ?>" value="classic" <?php checked( $o['snow_style'], 'classic' ); ?>> <?php esc_html_e( 'Classic (characters)', 'festivaat' ); ?></label>
								<label class="atdse-inline"><input type="radio" name="<?php echo esc_attr( self::name( 'snow_style' ) ); ?>" value="real" <?php checked( $o['snow_style'], 'real' ); ?>> <?php esc_html_e( 'Realistic (soft flakes + crystals)', 'festivaat' ); ?></label>
							</td>
						</tr>
						<tr data-fx="snow">
							<th scope="row"><?php esc_html_e( 'Snow color', 'festivaat' ); ?></th>
							<td><input type="text" class="atdse-color" value="<?php echo esc_attr( $o['color'] ); ?>" name="<?php echo esc_attr( self::name( 'color' ) ); ?>" data-default-color="#ffffff"></td>
						</tr>
						<tr data-fx="snow">
							<th scope="row"><?php esc_html_e( 'Dark mode while snowing', 'festivaat' ); ?></th>
							<td>
								<select name="<?php echo esc_attr( self::name( 'dark_mode' ) ); ?>" class="atdse-dark-mode">
									<option value="off" <?php selected( $o['dark_mode'], 'off' ); ?>><?php esc_html_e( 'Off — keep the site as it is', 'festivaat' ); ?></option>
									<option value="overlay" <?php selected( $o['dark_mode'], 'overlay' ); ?>><?php esc_html_e( 'Night overlay (recommended, safe with any theme)', 'festivaat' ); ?></option>
									<option value="invert" <?php selected( $o['dark_mode'], 'invert' ); ?>><?php esc_html_e( 'Switch the whole site to dark (invert colors)', 'festivaat' ); ?></option>
								</select>
								<div class="atdse-dark-overlay-opts" style="margin-top:8px">
									<label class="atdse-inline"><?php esc_html_e( 'Darkness', 'festivaat' ); ?> <?php self::number( 'dark_opacity', $o['dark_opacity'], 10, 85, '%', 5 ); ?></label>
									<label class="atdse-inline"><?php esc_html_e( 'Color', 'festivaat' ); ?> <input type="text" class="atdse-color" value="<?php echo esc_attr( $o['dark_color'] ); ?>" name="<?php echo esc_attr( self::name( 'dark_color' ) ); ?>" data-default-color="#0a1428"></label>
								</div>
								<p class="description"><?php esc_html_e( 'Makes white snow stand out on light websites. Only applied while snow is actually falling: when visitors turn it off, the snow ends after “Falling duration”, or Snow is not selected → the site returns to normal. Sites that already have a dark background are skipped.', 'festivaat' ); ?></p>
								<p class="description atdse-invert-note"><?php esc_html_e( 'Invert: text, backgrounds and menus turn dark; images, videos and logos keep their original colors. Some background images set by theme CSS may get inverted — preview first.', 'festivaat' ); ?></p>
							</td>
						</tr>
						<tr data-fx="snow" data-snow-style="classic">
							<th scope="row"><?php esc_html_e( 'Character', 'festivaat' ); ?></th>
							<td>
								<select name="<?php echo esc_attr( self::name( 'char' ) ); ?>">
									<?php foreach ( ATDSE_Plugin::char_choices() as $val => $label ) : ?>
										<option value="<?php echo esc_attr( $val ); ?>" <?php selected( $o['char'], (string) $val ); ?>><?php echo esc_html( $label ); ?></option>
									<?php endforeach; ?>
								</select>
								<label class="atdse-inline" style="margin-left:12px"><?php esc_html_e( 'Font size', 'festivaat' ); ?> <?php self::number( 'char_size', $o['char_size'], 8, 48 ); ?></label>
							</td>
						</tr>
						<tr data-fx="petal">
							<th scope="row"><?php esc_html_e( 'Blossom type', 'festivaat' ); ?></th>
							<td>
								<select name="<?php echo esc_attr( self::name( 'petal' ) ); ?>">
									<option value="mix" <?php selected( $o['petal'], 'mix' ); ?>><?php esc_html_e( 'Yellow apricot + pink peach', 'festivaat' ); ?></option>
									<option value="mai" <?php selected( $o['petal'], 'mai' ); ?>><?php esc_html_e( 'Yellow apricot only', 'festivaat' ); ?></option>
									<option value="dao" <?php selected( $o['petal'], 'dao' ); ?>><?php esc_html_e( 'Pink peach only', 'festivaat' ); ?></option>
								</select>
							</td>
						</tr>
						<tr data-fx="leaf">
							<th scope="row"><?php esc_html_e( 'Leaf type', 'festivaat' ); ?></th>
							<td>
								<select name="<?php echo esc_attr( self::name( 'leaf' ) ); ?>">
									<option value="mix" <?php selected( $o['leaf'], 'mix' ); ?>><?php esc_html_e( 'Maple + oval leaves', 'festivaat' ); ?></option>
									<option value="maple" <?php selected( $o['leaf'], 'maple' ); ?>><?php esc_html_e( 'Maple leaves only', 'festivaat' ); ?></option>
									<option value="oval" <?php selected( $o['leaf'], 'oval' ); ?>><?php esc_html_e( 'Oval leaves only', 'festivaat' ); ?></option>
								</select>
							</td>
						</tr>
						<tr data-fx="money">
							<th scope="row"><?php esc_html_e( 'Money type', 'festivaat' ); ?></th>
							<td>
								<select name="<?php echo esc_attr( self::name( 'money' ) ); ?>">
									<option value="mix" <?php selected( $o['money'], 'mix' ); ?>><?php esc_html_e( 'Coins + banknotes', 'festivaat' ); ?></option>
									<option value="coin" <?php selected( $o['money'], 'coin' ); ?>><?php esc_html_e( 'Gold coins only', 'festivaat' ); ?></option>
									<option value="bill" <?php selected( $o['money'], 'bill' ); ?>><?php esc_html_e( 'Banknotes only', 'festivaat' ); ?></option>
									<option value="lixi" <?php selected( $o['money'], 'lixi' ); ?>><?php esc_html_e( 'Lucky envelopes + coins (Tết)', 'festivaat' ); ?></option>
								</select>
							</td>
						</tr>
						<tr data-fx="any">
							<th scope="row"><?php esc_html_e( 'Amount', 'festivaat' ); ?></th>
							<td>
								<label class="atdse-inline"><?php esc_html_e( 'Desktop', 'festivaat' ); ?> <?php self::number( 'number_snow_pc', $o['number_snow_pc'], 0, 500, '' ); ?></label>
								<label class="atdse-inline"><?php esc_html_e( 'Mobile', 'festivaat' ); ?> <?php self::number( 'number_snow_mobile', $o['number_snow_mobile'], 0, 300, '' ); ?></label>
								<p class="description"><?php esc_html_e( 'Total number of falling items on screen. Reduced by 40% on low-end devices. Suggested: snow 60–150 / 20–50; blossoms, leaves, money 30–60 / 15–25 (desktop / mobile).', 'festivaat' ); ?></p>
							</td>
						</tr>
						<tr data-fx="any">
							<th scope="row"><?php esc_html_e( 'Falling speed', 'festivaat' ); ?></th>
							<td><?php self::number( 'speed', $o['speed'], 20, 300, '%', 10 ); ?></td>
						</tr>
						<tr data-fx="any">
							<th scope="row"><?php esc_html_e( 'Wind', 'festivaat' ); ?></th>
							<td><?php self::number( 'wind', $o['wind'], -5, 5, '' ); ?><p class="description"><?php esc_html_e( 'Negative: blows left, positive: blows right, 0: gentle sway.', 'festivaat' ); ?></p></td>
						</tr>
						<tr data-fx="any">
							<th scope="row"><?php esc_html_e( 'Mouse interaction', 'festivaat' ); ?></th>
							<td><?php self::yes_no( 'interaction', $o['interaction'] ); ?></td>
						</tr>
						<tr data-fx="any">
							<th scope="row"><?php esc_html_e( 'Show on mobile', 'festivaat' ); ?></th>
							<td><?php self::yes_no( 'show_on_mobile', $o['show_on_mobile'] ); ?></td>
						</tr>
						<tr data-fx="any">
							<th scope="row"><?php esc_html_e( 'Falling duration', 'festivaat' ); ?></th>
							<td><?php self::number( 'duration', $o['duration'], 0, 3600, __( 'seconds', 'festivaat' ) ); ?><p class="description"><?php esc_html_e( '0 = fall continuously. Enter a number of seconds to let the effect finish and stop by itself.', 'festivaat' ); ?></p></td>
						</tr>
					</tbody></table>
				</div>

				<div class="atdse-box">
					<h2><?php esc_html_e( '2. Decorations', 'festivaat' ); ?></h2>
					<p class="description"><?php esc_html_e( 'Each position is switched on/off and gets its own image, independently. Images are only loaded when the position is used.', 'festivaat' ); ?></p>
					<?php
					foreach ( self::slot_labels() as $slot => $label ) {
						self::render_slot( $slot, $label, $o );
					}
					?>
					<p><label><input type="checkbox" class="atdse-flip" data-target="<?php echo esc_attr( self::name( 'fade_at_end' ) ); ?>" <?php checked( $o['fade_at_end'], '1' ); ?>> <?php esc_html_e( 'Hide bottom corner images & footer banner when visitors reach the end of the page (so the footer is not covered)', 'festivaat' ); ?></label>
					<input type="hidden" name="<?php echo esc_attr( self::name( 'fade_at_end' ) ); ?>" value="<?php echo esc_attr( $o['fade_at_end'] ); ?>"></p>
				</div>

				<div class="atdse-box">
					<h2><?php esc_html_e( '3. User experience', 'festivaat' ); ?></h2>
					<table class="form-table" role="presentation"><tbody>
						<tr>
							<th scope="row"><?php esc_html_e( 'On/off button for visitors', 'festivaat' ); ?></th>
							<td><?php self::yes_no( 'toggle_button', $o['toggle_button'] ); ?></td>
						</tr>
						<tr class="atdse-toggle-row">
							<th scope="row"><?php esc_html_e( 'Button turns off', 'festivaat' ); ?></th>
							<td>
								<select name="<?php echo esc_attr( self::name( 'toggle_scope' ) ); ?>">
									<option value="all" <?php selected( $o['toggle_scope'], 'all' ); ?>><?php esc_html_e( 'Falling effects + decorations', 'festivaat' ); ?></option>
									<option value="snow" <?php selected( $o['toggle_scope'], 'snow' ); ?>><?php esc_html_e( 'Falling effects only (decorations always shown)', 'festivaat' ); ?></option>
								</select>
							</td>
						</tr>
						<tr class="atdse-toggle-row">
							<th scope="row"><?php esc_html_e( 'Button position', 'festivaat' ); ?></th>
							<td>
								<select name="<?php echo esc_attr( self::name( 'toggle_position' ) ); ?>">
									<option value="left" <?php selected( $o['toggle_position'], 'left' ); ?>><?php esc_html_e( 'Bottom left corner', 'festivaat' ); ?></option>
									<option value="right" <?php selected( $o['toggle_position'], 'right' ); ?>><?php esc_html_e( 'Bottom right corner', 'festivaat' ); ?></option>
								</select>
								<label class="atdse-inline" style="margin-left:12px"><?php esc_html_e( 'Distance from bottom', 'festivaat' ); ?> <?php self::number( 'toggle_offset', $o['toggle_offset'], 0, 600 ); ?></label>
								<p class="description"><?php esc_html_e( 'Increase the offset if it overlaps call, WhatsApp or chat buttons…', 'festivaat' ); ?></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Respect “Reduce motion”', 'festivaat' ); ?></th>
							<td><?php self::yes_no( 'respect_reduced', $o['respect_reduced'] ); ?><p class="description"><?php esc_html_e( 'Do not run falling effects for visitors who enabled “Reduce motion” or data saver.', 'festivaat' ); ?></p></td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Hide duplicate effects', 'festivaat' ); ?></th>
							<td><?php self::yes_no( 'hide_dupes', $o['hide_dupes'] ); ?><p class="description"><?php esc_html_e( 'Hide the snow/decorations of old 1.0.x snow plugins and hand-pasted “falling leaves” snippets (#ld1-effects-canvas) if they are still on the site.', 'festivaat' ); ?></p></td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Z-index', 'festivaat' ); ?></th>
							<td><input type="number" min="1" value="<?php echo (int) $o['zindex']; ?>" name="<?php echo esc_attr( self::name( 'zindex' ) ); ?>"><p class="description"><?php esc_html_e( 'Lower it if the effects cover your theme popups/menus.', 'festivaat' ); ?></p></td>
						</tr>
					</tbody></table>
				</div>

				<div class="atdse-box">
					<h2><?php esc_html_e( '4. Where & when to show', 'festivaat' ); ?></h2>
					<table class="form-table" role="presentation"><tbody>
						<tr>
							<th scope="row"><?php esc_html_e( 'Display on', 'festivaat' ); ?></th>
							<td>
								<select name="<?php echo esc_attr( self::name( 'display_on' ) ); ?>">
									<option value="all" <?php selected( $o['display_on'], 'all' ); ?>><?php esc_html_e( 'Entire website', 'festivaat' ); ?></option>
									<option value="home" <?php selected( $o['display_on'], 'home' ); ?>><?php esc_html_e( 'Home page only', 'festivaat' ); ?></option>
								</select>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Exclude pages/posts (IDs)', 'festivaat' ); ?></th>
							<td>
								<input type="text" class="regular-text" placeholder="12, 345" value="<?php echo esc_attr( $o['exclude_ids'] ); ?>" name="<?php echo esc_attr( self::name( 'exclude_ids' ) ); ?>">
								<p class="description"><?php esc_html_e( 'For example: checkout, cart, or ad landing pages.', 'festivaat' ); ?></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Seasonal schedule only', 'festivaat' ); ?></th>
							<td><?php self::yes_no( 'schedule_enable', $o['schedule_enable'] ); ?></td>
						</tr>
						<tr class="atdse-schedule-row">
							<th scope="row"><?php esc_html_e( 'Date range (repeats every year)', 'festivaat' ); ?></th>
							<td>
								<?php esc_html_e( 'From', 'festivaat' ); ?> <?php self::md_select( 'schedule_from', $o['schedule_from'] ); ?>
								&nbsp; <?php esc_html_e( 'to', 'festivaat' ); ?> <?php self::md_select( 'schedule_to', $o['schedule_to'] ); ?>
								<p class="description"><?php esc_html_e( 'Uses the site time zone and supports ranges across New Year (e.g. 1/12 → 15/1). If you use a cache plugin, clear the cache on the start date.', 'festivaat' ); ?></p>
							</td>
						</tr>
					</tbody></table>
				</div>

				<p class="atdse-save-summary"></p>
				<?php submit_button(); ?>
			</form>

			<?php self::render_donate(); ?>
		</div>
		<?php
	}

	/** MoMo QR image bundled with the plugin (never loaded from a remote server). */
	private static function momo_qr_src() {
		return ATDSE_Plugin::url( 'assets/admin/momo.jpg' );
	}

	/** "Support the author" card: PayPal, Buy Me a Coffee and MoMo. */
	private static function render_donate() {
		?>
		<div class="atdse-donate" id="atdse-donate">
			<div class="atdse-donate-text">
				<h2><span class="atdse-donate-icon"><svg class="atdse-cup" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M4 8h13v5a6 6 0 0 1-6 6H10a6 6 0 0 1-6-6V8Zm13 1h1.5a2.5 2.5 0 0 1 0 5H17v-1.6h1.5a.9.9 0 0 0 0-1.8H17V9ZM3 20.5h16v1.5H3v-1.5ZM8.2 2.3c.9.9.9 1.9.2 2.8-.4.5-.4.9.1 1.4l-.9.8c-.9-.9-.9-1.9-.2-2.8.4-.5.4-.9-.1-1.4l.9-.8Zm3.5 0c.9.9.9 1.9.2 2.8-.4.5-.4.9.1 1.4l-.9.8c-.9-.9-.9-1.9-.2-2.8.4-.5.4-.9-.1-1.4l.9-.8Z"/></svg></span> <?php esc_html_e( 'Enjoying FestivaAT?', 'festivaat' ); ?></h2>
				<p><?php esc_html_e( 'This plugin is free and always will be. If it brightens up your website, a small donation helps me keep improving it, add new effects and keep it compatible with every new WordPress version. Thank you!', 'festivaat' ); ?></p>
				<p class="atdse-donate-sign">— An Tran Digital · <a href="<?php echo esc_url( self::AUTHOR_URL ); ?>" target="_blank" rel="noopener">antrandigital.com</a></p>
			</div>
			<div class="atdse-donate-pay">
				<div class="atdse-donate-actions">
					<a class="atdse-btn-paypal" href="<?php echo esc_url( self::PAYPAL_URL ); ?>" target="_blank" rel="noopener noreferrer">
						<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path fill="currentColor" d="M7.1 21.3H3.6a.5.5 0 0 1-.5-.6L5.9 3.1A.9.9 0 0 1 6.8 2.4h6.6c3.3 0 5.5 1.7 4.9 5-.7 3.9-3.3 5.5-6.8 5.5H9.7a.9.9 0 0 0-.9.7l-1.7 7.7Zm12.1-12.9c.9 1 1.2 2.4.9 4.1-.7 3.9-3.3 5.5-6.8 5.5h-1a.9.9 0 0 0-.9.7l-.8 3.8a.6.6 0 0 1-.6.5H8.4l.2-.9 1-4.8h1.3c4.3 0 7.4-2 8.3-6.8v-.1Z"/></svg>
						<span><?php esc_html_e( 'Donate with PayPal', 'festivaat' ); ?><small><?php esc_html_e( 'Cards & PayPal, worldwide', 'festivaat' ); ?></small></span>
					</a>
					<a class="atdse-btn-bmc" href="<?php echo esc_url( self::BMC_URL ); ?>" target="_blank" rel="noopener noreferrer">
						<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path fill="currentColor" d="M4 8h13v5a6 6 0 0 1-6 6H10a6 6 0 0 1-6-6V8Zm13 1h1.5a2.5 2.5 0 0 1 0 5H17v-1.6h1.5a.9.9 0 0 0 0-1.8H17V9ZM3 20.5h16v1.5H3v-1.5ZM8.2 2.3c.9.9.9 1.9.2 2.8-.4.5-.4.9.1 1.4l-.9.8c-.9-.9-.9-1.9-.2-2.8.4-.5.4-.9-.1-1.4l.9-.8Zm3.5 0c.9.9.9 1.9.2 2.8-.4.5-.4.9.1 1.4l-.9.8c-.9-.9-.9-1.9-.2-2.8.4-.5.4-.9-.1-1.4l.9-.8Z"/></svg>
						<span><?php esc_html_e( 'Buy me a coffee', 'festivaat' ); ?><small><?php esc_html_e( 'One-off or monthly support', 'festivaat' ); ?></small></span>
					</a>
					<a class="atdse-btn-momo" href="<?php echo esc_url( self::MOMO_URL ); ?>" target="_blank" rel="noopener noreferrer">
						<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path fill="currentColor" d="M3 6.5A2.5 2.5 0 0 1 5.5 4h12A2.5 2.5 0 0 1 20 6.5V8h-5.5a4 4 0 0 0 0 8H20v1.5a2.5 2.5 0 0 1-2.5 2.5h-12A2.5 2.5 0 0 1 3 17.5v-11Zm11.5 3H21v5h-6.5a2.5 2.5 0 0 1 0-5Zm.2 1.4a1.1 1.1 0 1 0 0 2.2 1.1 1.1 0 0 0 0-2.2Z"/></svg>
						<span><?php esc_html_e( 'Donate via MoMo', 'festivaat' ); ?><small><?php esc_html_e( 'MoMo e-wallet (Vietnam)', 'festivaat' ); ?></small></span>
					</a>
				</div>
				<a class="atdse-momo-qr" href="<?php echo esc_url( self::MOMO_URL ); ?>" target="_blank" rel="noopener noreferrer">
					<img src="<?php echo esc_url( self::momo_qr_src() ); ?>" data-fallback="<?php echo esc_url( ATDSE_Plugin::url( 'assets/admin/momo-qr.svg' ) ); ?>" width="140" alt="<?php esc_attr_e( 'MoMo QR code', 'festivaat' ); ?>" loading="lazy" referrerpolicy="no-referrer">
					<span><?php esc_html_e( 'Scan with the MoMo app', 'festivaat' ); ?></span>
				</a>
			</div>
		</div>
		<?php
	}
}

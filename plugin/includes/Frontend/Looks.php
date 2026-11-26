<?php // phpcs:ignore WordPress.Files.FileName.NotHyphenatedLowercase,WordPress.Files.FileName.InvalidClassFileName -- PSR-4 class file, like the rest of includes/.
/**
 * Storefront looks shared by every Ashbi plugin.
 *
 * Customers see the plan selector on product pages, their subscriptions in My
 * Account and the cancellation screen. These follow the store's theme fonts and
 * text colours and take one of the four Ashbi looks (Minimal, Editorial, Bold,
 * Glass) plus one accent colour. Shape, depth and accent only: no behaviour,
 * markup or stored data changes.
 *
 * @package SpringDevs\Subscription\Frontend
 */

namespace SpringDevs\Subscription\Frontend;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Storefront look settings and styles.
 */
class Looks {

	/** Option holding the selected look. */
	const LOOK_OPTION = 'wp_subscription_storefront_look';

	/** Option holding the accent colour. */
	const ACCENT_OPTION = 'wp_subscription_storefront_accent';

	/** Default look. */
	const DEFAULT_LOOK = 'minimal';

	/** Default accent: Ashbi cobalt. */
	const DEFAULT_ACCENT = '#2457ff';

	/** Style handle every storefront stylesheet depends on. */
	const HANDLE = 'subscrpt_looks_css';

	/**
	 * Register hooks.
	 */
	public function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'register_style' ), 1 );
		add_filter( 'body_class', array( $this, 'body_class' ) );
	}

	/**
	 * The four shared looks, keyed by stored value.
	 *
	 * @return array<string,string>
	 */
	public static function looks() {
		return array(
			'minimal'   => __( 'Minimal: hairline borders, no shadow', 'subscription' ),
			'editorial' => __( 'Editorial: accent rules, bigger type', 'subscription' ),
			'bold'      => __( 'Bold: filled accent choices', 'subscription' ),
			'glass'     => __( 'Glass: soft, layered cards', 'subscription' ),
		);
	}

	/**
	 * Keep only a known look.
	 *
	 * @param mixed $value Raw value.
	 * @return string
	 */
	public static function sanitize_look( $value ) {
		$value = is_scalar( $value ) ? strtolower( trim( (string) $value ) ) : '';
		return array_key_exists( $value, self::looks() ) ? $value : self::DEFAULT_LOOK;
	}

	/**
	 * Keep only a #rgb or #rrggbb colour.
	 *
	 * @param mixed $value Raw value.
	 * @return string
	 */
	public static function sanitize_accent( $value ) {
		$value = is_scalar( $value ) ? trim( (string) $value ) : '';
		return 1 === preg_match( '/^#(?:[0-9a-fA-F]{3}){1,2}$/D', $value ) ? strtolower( $value ) : self::DEFAULT_ACCENT;
	}

	/**
	 * Saved look, cleaned.
	 *
	 * @return string
	 */
	public static function current_look() {
		return self::sanitize_look( get_option( self::LOOK_OPTION, self::DEFAULT_LOOK ) );
	}

	/**
	 * Saved accent, cleaned.
	 *
	 * @return string
	 */
	public static function current_accent() {
		return self::sanitize_accent( get_option( self::ACCENT_OPTION, self::DEFAULT_ACCENT ) );
	}

	/**
	 * Text colour that reads best on the accent (WCAG relative luminance).
	 *
	 * @param string $accent A cleaned hex colour.
	 * @return string #000000 or #ffffff.
	 */
	public static function ink_on( $accent ) {
		$hex = ltrim( self::sanitize_accent( $accent ), '#' );
		if ( 3 === strlen( $hex ) ) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}
		$channels = array_map(
			static function ( $pair ) {
				$c = hexdec( $pair ) / 255;
				return $c <= 0.04045 ? $c / 12.92 : ( ( $c + 0.055 ) / 1.055 ) ** 2.4;
			},
			str_split( $hex, 2 )
		);
		$luminance = 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
		// Contrast with white is (1.05)/(L+0.05); with black (L+0.05)/0.05. They meet at L≈0.179.
		return $luminance > 0.179 ? '#000000' : '#ffffff';
	}

	/**
	 * CSS custom properties for the accent, printed once.
	 *
	 * @return string
	 */
	public static function inline_css() {
		$accent = self::current_accent();
		return sprintf( ':root{--ashbsub-accent:%1$s;--ashbsub-on-accent:%2$s}', $accent, self::ink_on( $accent ) );
	}

	/**
	 * Register the shared looks stylesheet. Storefront styles list it as a
	 * dependency, so it only loads where they do.
	 */
	public function register_style() {
		wp_register_style( self::HANDLE, SUBSCRPT_ASSETS . '/css/frontend/looks.css', array(), SUBSCRPT_VERSION );
		wp_add_inline_style( self::HANDLE, self::inline_css() );
	}

	/**
	 * Add the look class to the storefront body.
	 *
	 * @param string[] $classes Body classes.
	 * @return string[]
	 */
	public function body_class( $classes ) {
		$classes[] = 'ashbsub-look--' . self::current_look();
		return $classes;
	}
}

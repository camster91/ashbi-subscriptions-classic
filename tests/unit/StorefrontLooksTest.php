<?php
/**
 * Shared Ashbi storefront looks: settings cleaning and accent contrast.
 *
 * @package AshbiSubscriptions\Tests
 */

use PHPUnit\Framework\TestCase;
use PHPUnit\Util\PHP\AbstractPhpProcess;

/** Run in a child process so the WordPress doubles stay isolated. */
final class StorefrontLooksTest extends TestCase {
	/** Only known looks and hex colours are stored; text on the accent stays readable. */
	public function test_looks_and_accent_are_cleaned_and_readable(): void {
		$class = dirname( __DIR__, 2 ) . '/plugin/includes/Frontend/Looks.php';
		$job   = '<?php
			define( "ABSPATH", "/" );
			$GLOBALS["opts"] = array();
			function __( $t ) { return $t; }
			function add_action() {}
			function add_filter() {}
			function get_option( $k, $d = false ) { return $GLOBALS["opts"][ $k ] ?? $d; }
			require ' . var_export( $class, true ) . ';
			use SpringDevs\Subscription\Frontend\Looks;
			$GLOBALS["opts"] = array( Looks::LOOK_OPTION => "neon", Looks::ACCENT_OPTION => "red;}body{display:none" );
			$fallback = array( Looks::current_look(), Looks::current_accent(), Looks::inline_css() );
			$GLOBALS["opts"] = array( Looks::LOOK_OPTION => " Glass ", Looks::ACCENT_OPTION => "#FFB568" );
			$saved = array( Looks::current_look(), Looks::current_accent() );
			echo json_encode( array(
				"looks"    => array_keys( Looks::looks() ),
				"bad"      => array( Looks::sanitize_look( array( "bold" ) ), Looks::sanitize_accent( "#12345" ), Looks::sanitize_accent( "javascript:alert(1)" ) ),
				"fallback" => $fallback,
				"saved"    => $saved,
				"ink"      => array( Looks::ink_on( "#2457ff" ), Looks::ink_on( "#ffb568" ), Looks::ink_on( "#fff" ), Looks::ink_on( "#192238" ) ),
			) );
		';

		$output = AbstractPhpProcess::factory()->runJob( $job );
		self::assertSame( '', $output['stderr'] );
		$data = json_decode( $output['stdout'], true );

		self::assertSame( array( 'minimal', 'editorial', 'bold', 'glass' ), $data['looks'] );
		self::assertSame( array( 'minimal', '#2457ff', '#2457ff' ), $data['bad'] );
		self::assertSame( 'minimal', $data['fallback'][0] );
		self::assertSame( '#2457ff', $data['fallback'][1] );
		self::assertSame( ':root{--ashbsub-accent:#2457ff;--ashbsub-on-accent:#ffffff}', $data['fallback'][2] );
		self::assertSame( array( 'glass', '#ffb568' ), $data['saved'] );
		self::assertSame( array( '#ffffff', '#000000', '#000000', '#ffffff' ), $data['ink'] );
	}
}

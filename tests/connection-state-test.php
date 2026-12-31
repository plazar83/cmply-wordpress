<?php
/**
 * Minimal callback-state test harness. Run with PHP 7.4+.
 */

define( 'ABSPATH', __DIR__ );
define( 'MINUTE_IN_SECONDS', 60 );
define( 'CMPLY_COOKIE_CONSENT_VERSION', '1.0.25' );
define( 'CMPLY_COOKIE_CONSENT_BASENAME', 'cmply/cmply.php' );

$test_user_id = 42;
$test_options = array();
$test_transients = array();
$test_remote_response = array();
$test_remote_requests = 0;
$test_remote_url = '';
$test_remote_args = array();
$test_is_admin = false;

class WP_Error {}

function get_current_user_id() {
	global $test_user_id;
	return $test_user_id;
}

function wp_generate_password() {
	return bin2hex( random_bytes( 10 ) );
}

function wp_salt() {
	return 'test-only-wordpress-auth-salt';
}

function get_option( $name, $default = false ) {
	global $test_options;
	return array_key_exists( $name, $test_options ) ? $test_options[ $name ] : $default;
}

function get_transient( $name ) {
	global $test_transients;
	return array_key_exists( $name, $test_transients ) ? $test_transients[ $name ] : false;
}

function set_transient( $name, $value ) {
	global $test_transients;
	$test_transients[ $name ] = $value;
	return true;
}

function delete_transient( $name ) {
	global $test_transients;
	unset( $test_transients[ $name ] );
	return true;
}

function wp_parse_args( $args, $defaults = array() ) {
	return array_merge( $defaults, $args );
}

function sanitize_text_field( $value ) {
	return trim( (string) $value );
}

function sanitize_key( $value ) {
	return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $value ) );
}

function sanitize_email( $value ) {
	return filter_var( $value, FILTER_SANITIZE_EMAIL );
}

function sanitize_textarea_field( $value ) {
	return trim( (string) $value );
}

function wp_unslash( $value ) {
	return $value;
}

function esc_url_raw( $value ) {
	return $value;
}

function esc_url( $value ) {
	return $value;
}

function wp_parse_url( $value, $component = -1 ) {
	return parse_url( $value, $component );
}

function is_admin() {
	global $test_is_admin;
	return $test_is_admin;
}

function esc_attr( $value ) {
	return htmlspecialchars( (string) $value, ENT_QUOTES, 'UTF-8' );
}

function esc_html_e( $value, $domain ) {
	echo esc_attr( $value );
}

function selected( $value, $expected ) {
	if ( $value === $expected ) {
		echo 'selected="selected"';
	}
}

function wp_create_nonce( $action ) {
	return 'cmply_connect_callback' === $action ? 'test-callback-nonce' : '';
}

function wp_verify_nonce( $nonce, $action ) {
	return 'cmply_connect_callback' === $action && 'test-callback-nonce' === $nonce ? 1 : false;
}

function admin_url( $path = '' ) {
	return 'https://example.test/wp-admin/' . ltrim( $path, '/' );
}

function home_url() {
	return 'https://example.test';
}

function wp_json_encode( $value ) {
	return json_encode( $value );
}

function wp_safe_remote_request( $url, $args ) {
	global $test_remote_response, $test_remote_requests, $test_remote_url, $test_remote_args;
	++$test_remote_requests;
	$test_remote_url = $url;
	$test_remote_args = $args;
	return $test_remote_response;
}

function is_wp_error( $value ) {
	return $value instanceof WP_Error;
}

function wp_remote_retrieve_response_code( $response ) {
	return $response['response']['code'] ?? 0;
}

function wp_remote_retrieve_body( $response ) {
	return $response['body'] ?? '';
}

function add_query_arg( $key, $value = null, $url = null ) {
	if ( is_array( $key ) ) {
		$args = $key;
		$url  = $value;
	} else {
		$args = array( $key => $value );
	}

	$parts = parse_url( $url );
	parse_str( $parts['query'] ?? '', $query );
	$query = array_merge( $query, $args );

	return $parts['scheme'] . '://' . $parts['host'] . ( $parts['path'] ?? '' ) . '?' . http_build_query( $query, '', '&', PHP_QUERY_RFC3986 );
}

function untrailingslashit( $value ) {
	return rtrim( $value, '/\\' );
}

require_once dirname( __DIR__ ) . '/includes/class-cmply.php';

$class   = new ReflectionClass( 'CMPly_Cookie_Consent' );
$create  = $class->getMethod( 'create_connection_state' );
$consume = $class->getMethod( 'consume_connection_state' );
$connect = $class->getMethod( 'connect_url' );
$validate_callback = $class->getMethod( 'validate_connect_callback_security' );
$normalize_gcm = $class->getMethod( 'normalize_gcm_defaults' );
$request_gcm = $class->getMethod( 'request_gcm_settings' );
$get_gcm = $class->getMethod( 'get_gcm_settings' );
$create->setAccessible( true );
$consume->setAccessible( true );
$connect->setAccessible( true );
$validate_callback->setAccessible( true );
$normalize_gcm->setAccessible( true );
$request_gcm->setAccessible( true );
$get_gcm->setAccessible( true );

function assert_state( $condition, $message ) {
	if ( ! $condition ) {
		fwrite( STDERR, "FAIL: {$message}\n" );
		exit( 1 );
	}
}

$first  = $create->invoke( null );
$second = $create->invoke( null );
assert_state( $consume->invoke( null, $first ), 'first concurrent state must remain valid' );
assert_state( $consume->invoke( null, $second ), 'second concurrent state must remain valid' );

$tampered = substr( $first, 0, -1 ) . ( 'a' === substr( $first, -1 ) ? 'b' : 'a' );
assert_state( ! $consume->invoke( null, $tampered ), 'tampered state must fail' );

$test_user_id = 7;
assert_state( ! $consume->invoke( null, $first ), 'state must be bound to its administrator' );
$test_user_id = 42;

$payload = '42.' . ( time() - 1 ) . '.expiredtoken';
$expired = $payload . '.' . hash_hmac( 'sha256', $payload, wp_salt( 'auth' ) );
assert_state( ! $consume->invoke( null, $expired ), 'expired state must fail' );

$connect_url = $connect->invoke( null );
parse_str( wp_parse_url( $connect_url, PHP_URL_QUERY ), $connect_query );
$return_url = $connect_query['return_url'] ?? '';
parse_str( wp_parse_url( $return_url, PHP_URL_QUERY ), $return_query );
assert_state( 'cmply_connect_callback' === ( $return_query['action'] ?? '' ), 'callback action must be preserved' );
assert_state( 'test-callback-nonce' === ( $return_query['_wpnonce'] ?? '' ), 'callback URL must include a WordPress nonce' );

$plugin_source = file_get_contents( dirname( __DIR__ ) . '/includes/class-cmply.php' );
assert_state( false !== strpos( $plugin_source, "wp_verify_nonce( \$nonce, 'cmply_connect_callback' )" ), 'callback handler must verify a returned WordPress nonce' );

$_GET = array( 'cmply_state' => $create->invoke( null ) );
assert_state( '' === $validate_callback->invoke( null ), 'a signed callback state must remain valid when the nested nonce is missing' );

$_GET = array(
	'cmply_state' => $create->invoke( null ),
	'_wpnonce'    => 'invalid-callback-nonce',
);
assert_state( 'callback_nonce' === $validate_callback->invoke( null ), 'an invalid returned nonce must be rejected' );

$_GET = array(
	'cmply_state' => $create->invoke( null ),
	'_wpnonce'    => 'test-callback-nonce',
);
assert_state( '' === $validate_callback->invoke( null ), 'a valid signed state and WordPress nonce must be accepted' );
$_GET = array();

$sanitized = CMPly_Cookie_Consent::sanitize_options(
	array(
		'plan'            => 'pro',
		'pageviews_used'  => 2443,
		'pageviews_limit' => 750000,
		'connection_id'   => 'connection-123',
		'last_synced_at'  => 123456,
	)
);
assert_state( 2443 === $sanitized['pageviews_used'], 'fresh pageview usage must survive sanitization' );
assert_state( 750000 === $sanitized['pageviews_limit'], 'fresh pageview limit must survive sanitization' );
assert_state( 'connection-123' === $sanitized['connection_id'], 'fresh connection ID must survive sanitization' );
assert_state( 123456 === $sanitized['last_synced_at'], 'last sync time must survive sanitization' );

$gcm_row = array(
	'region'                => 'de',
	'analytics_storage'     => 'denied',
	'ad_storage'            => 'denied',
	'functionality_storage' => 'granted',
	'security_storage'      => 'granted',
	'ad_user_data'          => 'denied',
	'ad_personalization'     => 'denied',
);
$gcm_defaults = $normalize_gcm->invoke( null, array( $gcm_row ) );
assert_state( is_array( $gcm_defaults ), 'valid GCM defaults must be accepted' );
assert_state( 'DE' === $gcm_defaults[0]['region'], 'GCM country codes must be normalized to uppercase' );

$global_row           = $gcm_row;
$global_row['region'] = 'ALL';
$global_defaults      = $normalize_gcm->invoke( null, array( $global_row ) );
assert_state( 'all' === $global_defaults[0]['region'], 'the global GCM region must be normalized to all' );

$duplicate_defaults = $normalize_gcm->invoke( null, array( $gcm_row, $gcm_row ) );
assert_state( false === $duplicate_defaults, 'duplicate GCM regions must be rejected' );

$invalid_region           = $gcm_row;
$invalid_region['region'] = 'europe';
assert_state( false === $normalize_gcm->invoke( null, array( $invalid_region ) ), 'invalid GCM regions must be rejected' );

$invalid_consent                      = $gcm_row;
$invalid_consent['analytics_storage'] = 'maybe';
assert_state( false === $normalize_gcm->invoke( null, array( $invalid_consent ) ), 'invalid consent states must be rejected' );
assert_state( false === $normalize_gcm->invoke( null, array() ), 'at least one GCM default row is required' );

$test_options['cmply_api_key'] = '11111111-1111-4111-8111-111111111111';
$gcm_options = array(
	'site_id'       => '22222222-2222-4222-8222-222222222222',
	'connection_id' => '33333333-3333-4333-8333-333333333333',
	'sdk_base_url'  => 'https://cmply.app',
);
$test_remote_response = array(
	'response' => array( 'code' => 200 ),
	'body'     => json_encode(
		array(
			'ok'   => true,
			'data' => array(
				'enabled'  => true,
				'mode'     => 'advanced',
				'defaults' => array( $gcm_row ),
			),
		)
	),
);
$gcm_response = $request_gcm->invoke( null, $gcm_options );
assert_state( ! empty( $gcm_response['ok'] ), 'valid CMPly GCM responses must be accepted' );

$test_remote_response = array( 'response' => array( 'code' => 401 ), 'body' => '{}' );
$gcm_response = $request_gcm->invoke( null, $gcm_options );
assert_state( 'connection_failed' === $gcm_response['error'], 'GCM authorization failures must be actionable' );

$test_remote_response = array( 'response' => array( 'code' => 500 ), 'body' => '{}' );
$gcm_response = $request_gcm->invoke( null, $gcm_options );
assert_state( 'service_unavailable' === $gcm_response['error'], 'GCM service failures must not be reported as validation failures' );

$test_remote_response = array(
	'response' => array( 'code' => 200 ),
	'body'     => json_encode( array( 'ok' => true, 'data' => array( 'enabled' => true, 'mode' => 'advanced', 'defaults' => array( $gcm_row ) ) ) ),
);
$test_remote_requests = 0;
$test_transients      = array();
assert_state( ! empty( $get_gcm->invoke( null, $gcm_options )['ok'] ), 'GCM settings must load from CMPly' );
assert_state( ! empty( $get_gcm->invoke( null, $gcm_options )['cached'] ), 'a second GCM read must use the transient cache' );
assert_state( 1 === $test_remote_requests, 'the GCM cache must prevent duplicate remote requests' );

assert_state( false !== strpos( $plugin_source, "set_transient( self::gcm_cache_key( \$options )" ), 'saved GCM settings must populate the cache' );
assert_state( false !== strpos( $plugin_source, "check_admin_referer( 'cmply_save_gcm' )" ), 'GCM updates must verify a WordPress nonce' );

// Existing installations must switch only SDK delivery and preserve all connection state.
$options_method = $class->getMethod( 'options' );
$sdk_url = $class->getMethod( 'sdk_url' );
$endpoint = $class->getMethod( 'service_endpoint' );
foreach ( array( $options_method, $sdk_url, $endpoint ) as $method ) {
	$method->setAccessible( true );
}
$legacy = array(
	'enabled' => 1, 'auto_inject' => 1, 'site_id' => $gcm_options['site_id'],
	'sdk_base_url' => 'https://cmply.app', 'sdk_version' => '3',
	'language' => 'nb', 'exclude_paths' => '/checkout/*',
	'connection_id' => $gcm_options['connection_id'], 'plan' => 'pro',
);
$test_options['cmply_options'] = $legacy;
$merged = $options_method->invoke( null );
assert_state( 'cdn' === $merged['sdk_delivery'], 'existing installation must default to CDN' );
assert_state( $legacy['site_id'] === $merged['site_id'] && $legacy['connection_id'] === $merged['connection_id'], 'existing connections must be preserved' );
assert_state( $gcm_options['site_id'] === $merged['site_id'] && 'nb' === $merged['language'] && '/checkout/*' === $merged['exclude_paths'], 'site and language settings must be preserved' );
assert_state( 'https://cdn.cmply.app/sdk/init.js?v=3' === $sdk_url->invoke( null, $merged ), 'SDK CDN URL must preserve version' );
assert_state( 'https://cdn.cmply.app/sdk/init.js' === $sdk_url->invoke( null, array() ), 'new installations default to CDN' );
$compat = CMPly_Cookie_Consent::sanitize_options( array_merge( $merged, array( 'sdk_delivery' => 'origin' ) ) );
assert_state( 'https://cmply.app/sdk/init.js?v=3' === $sdk_url->invoke( null, $compat ), 'compatibility option must restore origin SDK' );
$test_options['cmply_options'] = $compat;
assert_state( 'origin' === CMPly_Cookie_Consent::sanitize_options( $legacy )['sdk_delivery'], 'connection refresh must retain compatibility choice' );
foreach ( array( 'https://attacker.invalid', 'https://cdn.cmply.app', array( 'origin' ) ) as $bad ) {
	$san = CMPly_Cookie_Consent::sanitize_options( array_merge( $merged, array( 'sdk_base_url' => 'https://attacker.invalid', 'sdk_delivery' => $bad ) ) );
	assert_state( 'https://cmply.app' === $san['sdk_base_url'], 'legacy URL must be fixed to origin' );
	assert_state( 'cdn' === $san['sdk_delivery'], 'only a known SDK delivery choice is accepted' );
	assert_state( 'https://cdn.cmply.app/sdk/init.js?v=3' === $sdk_url->invoke( null, $san ), 'invalid delivery must never load third-party code' );
}
assert_state( 'cmply.app' === wp_parse_url( $connect->invoke( null ), PHP_URL_HOST ), 'Connect host must remain origin' );
assert_state( 'https://cmply.app/api/integrations/wordpress/connect/exchange' === $endpoint->invoke( null, '/api/integrations/wordpress/connect/exchange' ), 'exchange endpoint cannot use CDN' );
$test_remote_response = array( 'response' => array( 'code' => 200 ), 'body' => json_encode( array( 'ok' => true, 'data' => array( 'enabled' => true, 'mode' => 'advanced', 'defaults' => array( $gcm_row ) ) ) ) );
foreach ( array( 'cdn', 'origin' ) as $delivery ) {
	$input = array_merge( $gcm_options, array( 'sdk_delivery' => $delivery, 'sdk_base_url' => 'https://attacker.invalid' ) );
	assert_state( ! empty( $request_gcm->invoke( null, $input )['ok'] ), 'GCM must work on both delivery modes' );
	assert_state( 'cmply.app' === wp_parse_url( $test_remote_url, PHP_URL_HOST ), 'GCM credentials must go only to origin' );
	assert_state( 0 === $test_remote_args['redirection'], 'credential-bearing requests must not follow redirects' );
	assert_state( $test_options['cmply_api_key'] === json_decode( $test_remote_args['body'], true )['apiKey'], 'GCM must keep the existing API key' );
}
$test_options['cmply_options'] = $legacy;
$_SERVER['REQUEST_URI'] = '/article/';
ob_start();
CMPly_Cookie_Consent::print_sdk_script();
$html = ob_get_clean();
assert_state( 1 === substr_count( $html, '<script ' ), 'exactly one SDK tag must be printed' );
assert_state( false !== strpos( $html, 'src="https://cdn.cmply.app/sdk/init.js?v=3"' ), 'frontend must print CDN src' );
assert_state( false !== strpos( $html, 'data-site-id="' . $legacy['site_id'] . '"' ) && false !== strpos( $html, 'data-lang="nb"' ), 'existing attributes must be retained' );
assert_state( false === strpos( $html, 'async' ) && false === strpos( $html, 'defer' ), 'prior consent blocking requires synchronous loading' );
assert_state( false === strpos( $html, $test_options['cmply_api_key'] ), 'API key must never appear in public HTML' );
foreach ( array(
	array( 'enabled' => 0 ), array( 'auto_inject' => 0 ), array( 'site_id' => '' ),
) as $off ) {
	$test_options['cmply_options'] = array_merge( $legacy, $off );
	ob_start(); CMPly_Cookie_Consent::print_sdk_script(); $out = ob_get_clean();
	assert_state( '' === $out, 'disabled, manual and unconfigured sites must not inject SDK' );
}
$test_options['cmply_options'] = $legacy;
$_SERVER['REQUEST_URI'] = '/checkout/pay';
ob_start(); CMPly_Cookie_Consent::print_sdk_script(); $out = ob_get_clean();
assert_state( '' === $out, 'excluded pages must not inject SDK' );
$_SERVER['REQUEST_URI'] = '/article/';
$test_is_admin = true;
ob_start(); CMPly_Cookie_Consent::print_sdk_script(); $out = ob_get_clean();
assert_state( '' === $out, 'admin must not inject SDK' );
$test_is_admin = false;
$test_options['cmply_options'] = $compat;
ob_start(); CMPly_Cookie_Consent::print_sdk_script(); $out = ob_get_clean();
assert_state( false !== strpos( $out, 'src="https://cmply.app/sdk/init.js?v=3"' ), 'compatibility mode must print old URL' );
ob_start(); CMPly_Cookie_Consent::render_sdk_delivery_field(); $out = ob_get_clean();
assert_state( false !== strpos( $out, 'value="origin" selected="selected"' ), 'compatibility choice must be selected in settings' );
echo "Connection state and SDK delivery tests passed.\n";

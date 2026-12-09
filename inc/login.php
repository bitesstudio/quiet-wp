<?php
/**
 * Custom login screen: split layout, optional external SSO button, configurable footer.
 *
 * Login POSTs still go through core wp-login.php; only the default GET
 * screen is replaced. Failed signons are redirected back here with an
 * error code so the notice box can render it.
 *
 * @package Quiet
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Login URL carrying the current redirect target.
 */
function quiet_login_url( $extra = array() ) {
	$args = $extra;
	if ( isset( $_REQUEST['redirect_to'] ) ) {
		$args['redirect_to'] = wp_unslash( $_REQUEST['redirect_to'] );
	}
	return add_query_arg( $args, wp_login_url() );
}

/**
 * Map core error codes to friendly messages.
 */
function quiet_login_error_message( $code ) {
	$map = array(
		'invalid_username'  => __( '该用户名不存在。', 'quiet' ),
		'invalid_email'     => __( '该邮箱尚未注册。', 'quiet' ),
		'incorrect_password' => __( '密码错误，请重试。', 'quiet' ),
		'empty_username'    => __( '请填写邮箱和密码。', 'quiet' ),
		'empty_password'    => __( '请填写邮箱和密码。', 'quiet' ),
		'empty'             => __( '请填写邮箱和密码。', 'quiet' ),
		'test_cookie'       => __( '浏览器 Cookie 被禁用，请开启后重试。', 'quiet' ),
		'invalidkey'        => __( '重置链接无效。', 'quiet' ),
		'expiredkey'        => __( '重置链接已过期。', 'quiet' ),
	);
	if ( isset( $map[ $code ] ) ) {
		return $map[ $code ];
	}
	return __( '登录失败，请检查后重试。', 'quiet' );
}

/**
 * Assets for every wp-login.php screen (custom + core fallbacks).
 */
function quiet_login_assets() {
	wp_enqueue_style( 'quiet-login', get_template_directory_uri() . '/assets/css/login.css', array(), QUIET_VERSION );
	wp_enqueue_script( 'quiet-login', get_template_directory_uri() . '/assets/js/login.js', array(), QUIET_VERSION, true );
}
add_action( 'login_enqueue_scripts', 'quiet_login_assets' );

/**
 * Intercept the default login screen; leave every other flow to core.
 */
function quiet_login_maybe_render() {
	$action = isset( $_REQUEST['action'] ) ? sanitize_key( wp_unslash( $_REQUEST['action'] ) ) : 'login';
	if ( ! in_array( $action, array( 'login', '' ), true ) ) {
		return;
	}
	if ( isset( $_REQUEST['interim-login'] ) ) {
		return;
	}

	$is_post = isset( $_SERVER['REQUEST_METHOD'] ) && 'POST' === strtoupper( $_SERVER['REQUEST_METHOD'] );

	if ( $is_post ) {
		// Let core validate credentials, but bounce obviously broken posts
		// back to our screen so errors render in the notice box.
		if ( empty( $_POST['log'] ) || empty( $_POST['pwd'] ) ) {
			wp_safe_redirect( quiet_login_url( array( 'error' => 'empty' ) ) );
			exit;
		}
		if ( empty( $_COOKIE[ TEST_COOKIE ] ) ) {
			wp_safe_redirect( quiet_login_url( array( 'error' => 'test_cookie' ) ) );
			exit;
		}
		return;
	}

	$redirect_to = isset( $_REQUEST['redirect_to'] ) ? wp_unslash( $_REQUEST['redirect_to'] ) : home_url( '/' );
	$redirect_to = wp_validate_redirect( $redirect_to, home_url( '/' ) );

	if ( is_user_logged_in() && empty( $_REQUEST['reauth'] ) ) {
		wp_safe_redirect( $redirect_to );
		exit;
	}

	quiet_login_render();
	exit;
}
add_action( 'login_init', 'quiet_login_maybe_render', 1 );

/**
 * Failed signon: come back to the custom screen with the error code.
 */
function quiet_login_failed_redirect( $username, $error = null ) {
	if ( ! is_wp_error( $error ) ) {
		return;
	}

	if ( ! isset( $GLOBALS['pagenow'] ) || 'wp-login.php' !== $GLOBALS['pagenow'] ) {
		return;
	}

	if ( is_string( $username ) && '' !== $username ) {
		setcookie( 'quiet_last_log', rawurlencode( $username ), time() + 300, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
	}

	wp_safe_redirect( quiet_login_url( array( 'error' => $error->get_error_code() ) ) );
	exit;
}
add_action( 'wp_login_failed', 'quiet_login_failed_redirect', 10, 2 );

/**
 * The custom login document.
 */
function quiet_login_render() {
	nocache_headers();

	// Core expects this cookie to be present on the next POST.
	setcookie( TEST_COOKIE, 'WP Cookie check', time() + 3600, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
	if ( SITECOOKIEPATH !== COOKIEPATH ) {
		setcookie( TEST_COOKIE, 'WP Cookie check', time() + 3600, SITECOOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
	}

	$name  = get_bloginfo( 'name' );
	$error = isset( $_GET['error'] ) ? sanitize_key( wp_unslash( $_GET['error'] ) ) : '';

	$last_log = '';
	if ( isset( $_COOKIE['quiet_last_log'] ) ) {
		$last_log = sanitize_text_field( rawurldecode( wp_unslash( $_COOKIE['quiet_last_log'] ) ) );
		setcookie( 'quiet_last_log', '', time() - 3600, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
	}

	$notice = '';
	if ( $error ) {
		$notice = quiet_render_notice( 'error', __( '登录失败', 'quiet' ), '<p>' . esc_html( quiet_login_error_message( $error ) ) . '</p>' );
	} elseif ( isset( $_GET['loggedout'] ) ) {
		$notice = quiet_render_notice( 'success', '', '<p>' . esc_html__( '已退出登录。', 'quiet' ) . '</p>' );
	}

	$image   = quiet_mod( 'quiet_login_image' );
	$privacy = quiet_mod( 'quiet_login_privacy' );
	$terms   = quiet_mod( 'quiet_login_terms' );
	$copy    = quiet_mod( 'quiet_login_copyright' );
	if ( '' === $copy ) {
		$copy = '© ' . gmdate( 'Y' ) . ' ' . $name . '. All rights reserved.';
	}

	$sso_enable = (bool) quiet_mod( 'quiet_sso_enable' );
	$sso_url    = quiet_mod( 'quiet_sso_url' );
	$sso_label  = quiet_mod( 'quiet_sso_label' );
	if ( '' === $sso_label ) {
		$sso_label = __( '使用 SSO 登录', 'quiet' );
	}
	$sso_only   = (bool) quiet_mod( 'quiet_sso_only' );
	$show_sso   = $sso_enable && '' !== $sso_url;
	$show_local = ! ( $show_sso && $sso_only );

	$redirect_to = isset( $_REQUEST['redirect_to'] ) ? wp_unslash( $_REQUEST['redirect_to'] ) : home_url( '/' );
	$redirect_to = wp_validate_redirect( $redirect_to, home_url( '/' ) );
	?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php printf( esc_html__( '登录 ‹ %s', 'quiet' ), esc_html( $name ) ); ?></title>
<?php
	do_action( 'login_head' );
	do_action( 'login_enqueue_scripts' );
	wp_print_styles();
	quiet_theme_bootstrap();
?>
</head>
<body class="quiet-login-body">
	<div class="quiet-login-side">
		<?php if ( $image ) : ?>
			<img src="<?php echo esc_url( $image ); ?>" alt="">
		<?php else : ?>
			<div class="quiet-login-side-brand">
				<h2><?php bloginfo( 'name' ); ?></h2>
				<p><?php bloginfo( 'description' ); ?></p>
			</div>
		<?php endif; ?>
	</div>

	<div class="quiet-login-main">
		<div class="quiet-login-card">
			<h1 class="quiet-login-title">
				<?php
				printf(
					/* translators: %s: site name. */
					esc_html__( '登录 %s', 'quiet' ),
					esc_html( $name )
				);
				?>
			</h1>

			<?php echo $notice; // phpcs:ignore WordPress.Security.EscapeOutput -- built with escaped parts. ?>

			<?php if ( $show_sso ) : ?>
				<a class="quiet-sso-button<?php echo $show_local ? '' : ' solo'; ?>" href="<?php echo esc_url( $sso_url ); ?>">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l7 3v5c0 4.6-3 7.6-7 9-4-1.4-7-4.4-7-9V6z"/><path d="M9.5 11.5l2 2 3.5-3.5"/></svg>
					<span><?php echo esc_html( $sso_label ); ?></span>
				</a>
				<?php if ( $show_local ) : ?>
					<div class="quiet-login-or" role="separator"><span><?php esc_html_e( '或', 'quiet' ); ?></span></div>
				<?php endif; ?>
			<?php endif; ?>

			<?php if ( $show_local ) : ?>
			<div class="quiet-login-local">
				<form name="loginform" id="loginform" action="<?php echo esc_url( site_url( 'wp-login.php', 'login_post' ) ); ?>" method="post">
					<?php do_action( 'login_form' ); ?>

					<label for="user_login"><?php esc_html_e( '邮箱地址', 'quiet' ); ?></label>
					<input type="text" name="log" id="user_login" autocomplete="username" autocapitalize="off" placeholder="you@example.com" value="<?php echo esc_attr( $last_log ); ?>">

					<label for="user_pass"><?php esc_html_e( '密码', 'quiet' ); ?></label>
					<input type="password" name="pwd" id="user_pass" autocomplete="current-password" placeholder="••••••••" value="">

					<label class="quiet-login-remember">
						<input type="checkbox" name="rememberme" value="forever">
						<?php esc_html_e( '保持登录', 'quiet' ); ?>
					</label>

					<input type="hidden" name="redirect_to" value="<?php echo esc_url( $redirect_to ); ?>">
					<input type="hidden" name="testcookie" value="1">
					<button type="submit" name="wp-submit" class="quiet-login-submit"><?php esc_html_e( '登录', 'quiet' ); ?></button>

					<?php echo apply_filters( 'login_form_bottom', '' ); ?>
				</form>

				<div class="quiet-login-links">
					<a href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( '忘记密码？', 'quiet' ); ?></a>
					<?php if ( get_option( 'users_can_register' ) ) : ?>
						<a href="<?php echo esc_url( wp_registration_url() ); ?>"><?php esc_html_e( '注册', 'quiet' ); ?></a>
					<?php endif; ?>
				</div>
			</div>
			<?php endif; ?>
		</div>

		<footer class="quiet-login-footer">
			<?php if ( $privacy || $terms ) : ?>
				<nav aria-label="<?php esc_attr_e( '协议', 'quiet' ); ?>">
					<?php if ( $privacy ) : ?>
						<a href="<?php echo esc_url( $privacy ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '隐私政策', 'quiet' ); ?></a>
					<?php endif; ?>
					<?php if ( $terms ) : ?>
						<a href="<?php echo esc_url( $terms ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( '服务条款', 'quiet' ); ?></a>
					<?php endif; ?>
				</nav>
			<?php endif; ?>
			<p><?php echo esc_html( $copy ); ?></p>
		</footer>
	</div>
<?php
	do_action( 'login_footer' );
	wp_print_footer_scripts();
?>
</body>
</html>
	<?php
}

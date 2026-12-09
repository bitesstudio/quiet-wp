<?php
/**
 * Header.
 *
 * @package Quiet
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#quiet-main"><?php esc_html_e( '跳到主要内容', 'quiet' ); ?></a>

<header class="site-header">
	<div class="header-inner">
		<div class="brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="brand-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<svg class="brand-mark" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 2l2.4 7.6L22 12l-7.6 2.4L12 22l-2.4-7.6L2 12l7.6-2.4z"/></svg>
					<span class="brand-name"><?php bloginfo( 'name' ); ?></span>
				</a>
			<?php endif; ?>
		</div>

		<nav id="quiet-site-nav" class="site-nav" aria-label="<?php esc_attr_e( '主导航', 'quiet' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'nav-list',
					'fallback_cb'    => 'quiet_menu_fallback',
					'depth'          => 2,
				)
			);
			?>
		</nav>

		<div class="header-actions">
			<?php if ( quiet_mod( 'quiet_show_login' ) ) : ?>
				<?php if ( is_user_logged_in() ) : ?>
					<a class="login-link" href="<?php echo esc_url( admin_url() ); ?>"><?php esc_html_e( '控制台', 'quiet' ); ?></a>
				<?php else : ?>
					<a class="login-link" href="<?php echo esc_url( wp_login_url() ); ?>"><?php esc_html_e( '登录', 'quiet' ); ?></a>
				<?php endif; ?>
			<?php endif; ?>

			<button class="icon-btn theme-toggle" type="button" data-theme-toggle aria-pressed="false" aria-label="<?php esc_attr_e( '切换深色模式', 'quiet' ); ?>">
				<svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
				<svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
			</button>

			<button class="icon-btn" type="button" data-search-toggle aria-expanded="false" aria-controls="quiet-search-panel" aria-label="<?php esc_attr_e( '搜索', 'quiet' ); ?>">
				<?php quiet_icon( 'search' ); ?>
			</button>

			<?php
			$btn_text = quiet_mod( 'quiet_header_btn_text' );
			$btn_url  = quiet_mod( 'quiet_header_btn_url' );
			if ( $btn_text && $btn_url ) :
				$btn_host  = wp_parse_url( $btn_url, PHP_URL_HOST );
				$site_host = wp_parse_url( home_url( '/' ), PHP_URL_HOST );
				$btn_ext   = ( $btn_host && $btn_host !== $site_host );
				?>
				<a class="pill-btn" href="<?php echo esc_url( $btn_url ); ?>"<?php echo $btn_ext ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html( $btn_text ); ?></a>
			<?php endif; ?>

			<button class="icon-btn menu-toggle" type="button" data-menu-toggle aria-expanded="false" aria-controls="quiet-site-nav" aria-label="<?php esc_attr_e( '菜单', 'quiet' ); ?>">
				<?php quiet_icon( 'menu' ); ?>
			</button>
		</div>
	</div>

	<div id="quiet-search-panel" class="search-panel" hidden>
		<div class="container">
			<?php get_search_form(); ?>
		</div>
	</div>
</header>

<main id="quiet-main" class="site-main">

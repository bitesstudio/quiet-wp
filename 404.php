<?php
/**
 * 404.
 *
 * @package Quiet
 */

get_header();
?>
<div class="container">
	<div class="empty-state error-404">
		<p class="big-404">404</p>
		<h1><?php esc_html_e( '页面不存在', 'quiet' ); ?></h1>
		<p><?php esc_html_e( '链接可能已失效，或者页面已被移动。试试搜索？', 'quiet' ); ?></p>
		<?php get_search_form(); ?>
		<a class="pill-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( '返回首页', 'quiet' ); ?></a>
	</div>
</div>
<?php
get_footer();

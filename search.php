<?php
/**
 * Search results.
 *
 * @package Quiet
 */

get_header();
?>
<div class="container">
	<?php quiet_breadcrumbs(); ?>
	<header class="archive-header">
		<h1 class="archive-title">
			<?php
			printf(
				/* translators: %s: search query. */
				esc_html__( '搜索：%s', 'quiet' ),
				esc_html( get_search_query() )
			);
			?>
		</h1>
		<p class="archive-desc">
			<?php
			printf(
				/* translators: %s: number of results. */
				esc_html__( '共找到 %s 个结果', 'quiet' ),
				esc_html( number_format_i18n( $GLOBALS['wp_query']->found_posts ) )
			);
			?>
		</p>
		<div class="search-again"><?php get_search_form(); ?></div>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="post-list">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/post', 'row' );
			endwhile;
			?>
		</div>
		<?php quiet_pagination(); ?>
	<?php else : ?>
		<div class="empty-state">
			<h1><?php esc_html_e( '没有找到相关内容', 'quiet' ); ?></h1>
			<p><?php esc_html_e( '换个关键词试试，或者浏览首页的最新文章。', 'quiet' ); ?></p>
			<a class="pill-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( '返回首页', 'quiet' ); ?></a>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();

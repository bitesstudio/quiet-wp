<?php
/**
 * Archive: category, tag, author, date.
 *
 * @package Quiet
 */

get_header();
?>
<div class="container">
	<?php quiet_breadcrumbs(); ?>
	<header class="archive-header">
		<h1 class="archive-title"><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
		<?php the_archive_description( '<div class="archive-desc">', '</div>' ); ?>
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
			<h1><?php esc_html_e( '这里还没有内容', 'quiet' ); ?></h1>
			<p><?php esc_html_e( '该归档下暂时没有文章。', 'quiet' ); ?></p>
		</div>
	<?php endif; ?>
</div>
<?php
get_footer();

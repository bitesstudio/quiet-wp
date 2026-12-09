<?php
/**
 * Main template: home post list and generic fallback.
 *
 * @package Quiet
 */

get_header();
?>
<div class="container">

	<?php if ( is_home() && ! is_paged() ) : ?>
		<?php
		$quiet_intro = quiet_mod( 'quiet_home_intro' );
		if ( '' === $quiet_intro ) {
			$quiet_intro = get_bloginfo( 'description' );
		}
		?>
		<section class="hero">
			<div class="hero-head">
				<span class="hero-icon">
					<?php if ( has_site_icon() ) : ?>
						<img src="<?php echo esc_url( get_site_icon_url( 96 ) ); ?>" alt="">
					<?php else : ?>
						<?php echo esc_html( wp_html_excerpt( get_bloginfo( 'name' ), 1, '' ) ); ?>
					<?php endif; ?>
				</span>
				<h1 class="hero-title"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
			</div>
			<?php if ( $quiet_intro ) : ?>
				<p class="hero-desc"><?php echo esc_html( $quiet_intro ); ?></p>
			<?php endif; ?>
		</section>

		<?php quiet_action_cards(); ?>
		<h2 class="section-label"><?php esc_html_e( '最新文章', 'quiet' ); ?></h2>
	<?php else : ?>
		<h2 class="section-label section-label-top">
			<?php
			if ( is_paged() ) {
				printf(
					/* translators: %s: page number. */
					esc_html__( '文章 · 第 %s 页', 'quiet' ),
					esc_html( number_format_i18n( get_query_var( 'paged' ) ) )
				);
			} else {
				esc_html_e( '文章', 'quiet' );
			}
			?>
		</h2>
	<?php endif; ?>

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
			<h1><?php esc_html_e( '还没有内容', 'quiet' ); ?></h1>
			<p><?php esc_html_e( '这里暂时没有文章，稍后再来看看吧。', 'quiet' ); ?></p>
			<?php get_search_form(); ?>
		</div>
	<?php endif; ?>

</div>
<?php
get_footer();

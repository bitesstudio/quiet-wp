<?php
/**
 * Single post.
 *
 * @package Quiet
 */

get_header();
?>
<div class="container prose-width">
	<?php
	while ( have_posts() ) :
		the_post();
		quiet_breadcrumbs();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-article' ); ?>>
			<header class="single-header">
				<h1 class="single-title"><?php the_title(); ?></h1>
				<div class="single-meta">
					<?php echo get_avatar( get_the_author_meta( 'ID' ), 28 ); ?>
					<span class="meta-author"><?php the_author(); ?></span>
					<span class="meta-dot">&middot;</span>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y 年 n 月 j 日' ) ); ?></time>
					<span class="meta-dot">&middot;</span>
					<span>
						<?php
						printf(
							/* translators: %s: reading time in minutes. */
							esc_html__( '约 %s 分钟读完', 'quiet' ),
							esc_html( number_format_i18n( quiet_reading_time() ) )
						);
						?>
					</span>
				</div>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="entry-thumb"><?php the_post_thumbnail( 'large' ); ?></figure>
			<?php endif; ?>

			<div class="prose">
				<?php
				the_content();
				quiet_link_pages();
				?>
			</div>

			<?php if ( has_tag() ) : ?>
				<div class="tag-row"><?php the_tags( '', '', '' ); ?></div>
			<?php endif; ?>
		</article>

		<?php
		quiet_post_nav();
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	endwhile;
	?>
</div>
<?php
get_footer();

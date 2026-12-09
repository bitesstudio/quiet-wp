<?php
/**
 * Static page.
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
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'page-article' ); ?>>
			<header class="single-header">
				<h1 class="single-title"><?php the_title(); ?></h1>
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
		</article>

		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	endwhile;
	?>
</div>
<?php
get_footer();

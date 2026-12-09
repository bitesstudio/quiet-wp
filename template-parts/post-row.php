<?php
/**
 * One post row in a list.
 *
 * @package Quiet
 */
?>
<article <?php post_class( 'post-row-item' ); ?>>
	<a class="post-row" href="<?php the_permalink(); ?>">
		<?php quiet_row_thumb(); ?>
		<div class="row-main">
			<div class="row-top">
				<h2 class="row-title"><?php the_title(); ?></h2>
				<?php quiet_row_meta(); ?>
			</div>
			<p class="row-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		</div>
	</a>
</article>

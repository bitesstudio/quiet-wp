<?php
/**
 * Search form.
 *
 * @package Quiet
 */

$quiet_search_id = wp_unique_id( 'quiet-search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $quiet_search_id ); ?>"><?php esc_html_e( '搜索', 'quiet' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $quiet_search_id ); ?>" class="search-input" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( '搜索文章…', 'quiet' ); ?>">
	<button type="submit" class="search-submit" aria-label="<?php esc_attr_e( '搜索', 'quiet' ); ?>">
		<?php quiet_icon( 'arrow' ); ?>
	</button>
</form>

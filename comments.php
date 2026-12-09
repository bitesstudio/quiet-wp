<?php
/**
 * Comments area.
 *
 * @package Quiet
 */

if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			printf(
				/* translators: %s: comment count. */
				esc_html( _n( '%s 条评论', '%s 条评论', get_comments_number(), 'quiet' ) ),
				esc_html( number_format_i18n( get_comments_number() ) )
			);
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 36,
					'callback'    => 'quiet_comment',
				)
			);
			?>
		</ol>

		<?php
		the_comments_navigation(
			array(
				'prev_text' => __( '← 较早评论', 'quiet' ),
				'next_text' => __( '较新评论 →', 'quiet' ),
			)
		);
		?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="no-comments"><?php esc_html_e( '评论已关闭。', 'quiet' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form(
		array(
			'title_reply'         => __( '发表回复', 'quiet' ),
			'label_submit'        => __( '提交评论', 'quiet' ),
			'comment_notes_after' => '',
			'class_submit'        => 'submit',
		)
	);
	?>
</div>

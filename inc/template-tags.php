<?php
/**
 * Template tags: icons, breadcrumbs, meta, cards, comments.
 *
 * @package Quiet
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Inline SVG icon (trusted, fixed markup).
 */
function quiet_get_icon( $name ) {
	$icons = array(
		'sparkle' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 2l2.4 7.6L22 12l-7.6 2.4L12 22l-2.4-7.6L2 12l7.6-2.4z"/></svg>',
		'search'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.5-4.5"/></svg>',
		'chevron' => '<svg class="crumb-sep" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M9 6l6 6-6 6"/></svg>',
		'arrow'   => '<svg class="card-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg>',
		'user'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/></svg>',
		'calendar' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/></svg>',
		'chat'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>',
		'menu'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M4 7h16M4 12h16M4 17h16"/></svg>',
		'close'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18"/></svg>',
	);
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

function quiet_icon( $name ) {
	echo quiet_get_icon( $name ); // phpcs:ignore WordPress.Security.EscapeOutput -- fixed SVG markup.
}

/**
 * Breadcrumbs: 首页 › 分类 › 标题.
 */
function quiet_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}

	$items   = array();
	$items[] = array( home_url( '/' ), __( '首页', 'quiet' ) );

	if ( is_home() ) {
		$items[] = array( '', __( '文章', 'quiet' ) );
	} elseif ( is_singular( 'post' ) ) {
		$cats = get_the_category();
		if ( ! empty( $cats ) ) {
			$items[] = array( get_category_link( $cats[0] ), $cats[0]->name );
		}
		$items[] = array( '', wp_html_excerpt( get_the_title(), 28, '…' ) );
	} elseif ( is_page() ) {
		$ancestors = array_reverse( get_post_ancestors( get_the_ID() ) );
		foreach ( $ancestors as $ancestor ) {
			$items[] = array( get_permalink( $ancestor ), get_the_title( $ancestor ) );
		}
		$items[] = array( '', wp_html_excerpt( get_the_title(), 28, '…' ) );
	} elseif ( is_category() ) {
		$items[] = array( '', single_cat_title( '', false ) );
	} elseif ( is_tag() ) {
		$items[] = array( '', single_tag_title( '', false ) );
	} elseif ( is_author() ) {
		$items[] = array( '', get_the_author() );
	} elseif ( is_year() ) {
		$items[] = array( '', get_the_date( 'Y' ) );
	} elseif ( is_month() ) {
		$items[] = array( '', get_the_date( 'Y 年 n 月' ) );
	} elseif ( is_day() ) {
		$items[] = array( '', get_the_date( 'Y 年 n 月 j 日' ) );
	} elseif ( is_search() ) {
		$items[] = array( '', __( '搜索', 'quiet' ) );
	} elseif ( is_404() ) {
		$items[] = array( '', '404' );
	} elseif ( is_archive() ) {
		$items[] = array( '', wp_strip_all_tags( get_the_archive_title() ) );
	}

	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( '面包屑导航', 'quiet' ) . '"><ol>';
	$last = count( $items ) - 1;
	foreach ( $items as $i => $item ) {
		echo '<li>';
		if ( $i > 0 ) {
			quiet_icon( 'chevron' );
		}
		if ( $i === $last || empty( $item[0] ) ) {
			echo '<span class="crumb-current" aria-current="page">' . esc_html( $item[1] ) . '</span>';
		} else {
			echo '<a href="' . esc_url( $item[0] ) . '">' . esc_html( $item[1] ) . '</a>';
		}
		echo '</li>';
	}
	echo '</ol></nav>';
}

/**
 * Meta row for list items: author / date / comments.
 */
function quiet_row_meta() {
	echo '<span class="row-meta">';
	echo '<span class="meta-item">' . quiet_get_icon( 'user' ) . esc_html( get_the_author() ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '<span class="meta-item">' . quiet_get_icon( 'calendar' ) . esc_html( get_the_date( 'Y-m-d' ) ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
	if ( comments_open() || get_comments_number() > 0 ) {
		echo '<span class="meta-item">' . quiet_get_icon( 'chat' ) . esc_html( number_format_i18n( get_comments_number() ) ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</span>';
}

/**
 * Square thumbnail with a graceful initial-letter fallback.
 */
function quiet_row_thumb() {
	echo '<div class="row-thumb">';
	if ( has_post_thumbnail() ) {
		the_post_thumbnail( 'quiet-thumb', array( 'alt' => the_title_attribute( array( 'echo' => false ) ) ) );
	} else {
		echo esc_html( wp_html_excerpt( get_the_title(), 1, '' ) );
	}
	echo '</div>';
}

/**
 * Two action cards on the home page.
 */
function quiet_action_cards() {
	$title1 = quiet_mod( 'quiet_card1_title' );
	$title2 = quiet_mod( 'quiet_card2_title' );
	if ( ! $title1 && ! $title2 ) {
		return;
	}

	$posts_page = (int) get_option( 'page_for_posts' );
	$url1       = quiet_mod( 'quiet_card1_url' );
	if ( ! $url1 ) {
		$url1 = $posts_page ? get_permalink( $posts_page ) : home_url( '/' );
	}
	$url2  = quiet_mod( 'quiet_card2_url' );
	$count = (int) wp_count_posts()->publish;

	echo '<div class="card-grid">';

	if ( $title1 ) {
		echo '<a class="card" href="' . esc_url( $url1 ) . '">';
		echo '<div class="card-title"><span>' . esc_html( $title1 ) . '</span>' . quiet_get_icon( 'arrow' ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<p class="card-desc">' . esc_html( quiet_mod( 'quiet_card1_desc' ) ) . '</p>';

		$meta     = sprintf( __( '共 %s 篇', 'quiet' ), number_format_i18n( $count ) );
		$last_mod = get_lastpostdate( 'blog' );
		if ( $last_mod && '1970-01-01 00:00:00' !== $last_mod ) {
			$meta .= sprintf( __( ' · 最近更新 %s', 'quiet' ), mysql2date( 'Y 年 n 月 j 日', $last_mod ) );
		}
		echo '<p class="card-meta">' . esc_html( $meta ) . '</p>';
		echo '</a>';
	}

	if ( $title2 ) {
		echo '<div class="card">';
		if ( $url2 ) {
			echo '<a class="card-title" href="' . esc_url( $url2 ) . '"><span>' . esc_html( $title2 ) . '</span>' . quiet_get_icon( 'arrow' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
		} else {
			echo '<div class="card-title"><span>' . esc_html( $title2 ) . '</span></div>';
		}
		echo '<p class="card-desc">' . esc_html( quiet_mod( 'quiet_card2_desc' ) ) . '</p>';

		$cats = get_categories(
			array(
				'orderby'    => 'count',
				'order'      => 'DESC',
				'number'     => 5,
				'hide_empty' => true,
			)
		);
		echo '<div class="chip-row">';
		if ( ! empty( $cats ) ) {
			foreach ( $cats as $cat ) {
				echo '<a class="chip" href="' . esc_url( get_category_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>';
			}
		} else {
			echo '<a class="chip" href="' . esc_url( home_url( '/feed/' ) ) . '">RSS</a>';
		}
		echo '</div></div>';
	}

	echo '</div>';
}

/**
 * Floating recommendation card (bottom right).
 */
function quiet_floating_card() {
	if ( ! quiet_mod( 'quiet_float_enable' ) ) {
		return;
	}
	$title = quiet_mod( 'quiet_float_title' );
	$text  = quiet_mod( 'quiet_float_text' );
	if ( ! $title && ! $text ) {
		return;
	}
	$sub   = quiet_mod( 'quiet_float_sub' );
	$url   = quiet_mod( 'quiet_float_url' );
	$image = quiet_mod( 'quiet_float_image' );

	echo '<aside id="quiet-float-card" class="float-card" aria-label="' . esc_attr__( '推荐卡片', 'quiet' ) . '">';
	echo '<button type="button" class="float-card-close" data-float-close aria-label="' . esc_attr__( '关闭卡片', 'quiet' ) . '">' . quiet_get_icon( 'close' ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '<div class="float-card-head"><span class="float-card-logo">';
	if ( $image ) {
		echo '<img src="' . esc_url( $image ) . '" alt="" loading="lazy">';
	} else {
		quiet_icon( 'sparkle' );
	}
	echo '</span><div>';
	if ( $title ) {
		if ( $url ) {
			echo '<div class="float-card-title"><a href="' . esc_url( $url ) . '">' . esc_html( $title ) . '</a></div>';
		} else {
			echo '<div class="float-card-title">' . esc_html( $title ) . '</div>';
		}
	}
	if ( $sub ) {
		echo '<div class="float-card-sub">' . esc_html( $sub ) . '</div>';
	}
	echo '</div></div>';
	if ( $text ) {
		echo '<p class="float-card-text">' . esc_html( $text ) . '</p>';
	}
	echo '</aside>';
}

/**
 * Previous / next post as two quiet cards.
 */
function quiet_post_nav() {
	$prev = get_previous_post();
	$next = get_next_post();
	if ( ! $prev && ! $next ) {
		return;
	}
	echo '<nav class="post-nav-cards" aria-label="' . esc_attr__( '文章导航', 'quiet' ) . '">';
	if ( $prev ) {
		echo '<a class="post-nav-card prev" href="' . esc_url( get_permalink( $prev ) ) . '"><div class="nav-label">' . esc_html__( '← 上一篇', 'quiet' ) . '</div><div class="nav-title">' . esc_html( get_the_title( $prev ) ) . '</div></a>';
	} else {
		echo '<span class="post-nav-card placeholder">' . esc_html__( '没有更早的文章了', 'quiet' ) . '</span>';
	}
	if ( $next ) {
		echo '<a class="post-nav-card next" href="' . esc_url( get_permalink( $next ) ) . '"><div class="nav-label">' . esc_html__( '下一篇 →', 'quiet' ) . '</div><div class="nav-title">' . esc_html( get_the_title( $next ) ) . '</div></a>';
	} else {
		echo '<span class="post-nav-card placeholder">' . esc_html__( '没有更新的文章了', 'quiet' ) . '</span>';
	}
	echo '</nav>';
}

/**
 * Rough reading time, CJK friendly (~400 chars/min).
 */
function quiet_reading_time() {
	$text = wp_strip_all_tags( strip_shortcodes( get_post_field( 'post_content', get_the_ID() ) ) );
	$len  = function_exists( 'mb_strlen' ) ? mb_strlen( $text, 'UTF-8' ) : strlen( $text );
	return max( 1, (int) ceil( $len / 400 ) );
}

/**
 * Numbered pagination.
 */
function quiet_pagination() {
	echo '<div class="quiet-pagination">';
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => __( '← 上一页', 'quiet' ),
			'next_text'          => __( '下一页 →', 'quiet' ),
			'screen_reader_text' => __( '文章导航', 'quiet' ),
		)
	);
	echo '</div>';
}

/**
 * Paginated post (<!--nextpage-->).
 */
function quiet_link_pages() {
	wp_link_pages(
		array(
			'before'      => '<div class="page-links">',
			'after'       => '</div>',
			'link_before' => '<span>',
			'link_after'  => '</span>',
		)
	);
}

/**
 * Single comment callback.
 */
function quiet_comment( $comment, $args, $depth ) {
	?>
	<li <?php comment_class( 'comment-item' ); ?> id="comment-<?php comment_ID(); ?>">
		<div class="comment-body">
			<div class="comment-avatar"><?php echo get_avatar( $comment, 36 ); ?></div>
			<div class="comment-main">
				<div class="comment-meta">
					<span class="comment-author"><?php comment_author(); ?></span>
					<time class="comment-date" datetime="<?php echo esc_attr( get_comment_date( 'c' ) ); ?>"><?php echo esc_html( get_comment_date( 'Y-m-d' ) ); ?></time>
				</div>
				<?php if ( '0' === $comment->comment_approved ) : ?>
					<p class="comment-awaiting"><?php esc_html_e( '评论正在审核中…', 'quiet' ); ?></p>
				<?php endif; ?>
				<div class="comment-content"><?php comment_text(); ?></div>
				<div class="comment-reply">
					<?php
					comment_reply_link(
						array_merge(
							$args,
							array(
								'depth'     => $depth,
								'max_depth' => $args['max_depth'],
								'reply_text' => __( '回复', 'quiet' ),
							)
						)
					);
					?>
				</div>
			</div>
		</div>
	<?php
	// Note: closing </li> is added by WordPress.
}

/**
 * Notice icon per level (trusted, fixed markup).
 */
function quiet_notice_icon( $level ) {
	$icons = array(
		'success' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M8.5 12.2l2.4 2.4 4.6-5"/></svg>',
		'warning' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10.3 3.9L1.9 18a2 2 0 0 0 1.7 3h16.8a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/></svg>',
		'error'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M9 9l6 6M15 9l-6 6"/></svg>',
		'info'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>',
	);
	return isset( $icons[ $level ] ) ? $icons[ $level ] : $icons['info'];
}

/**
 * Default notice title per level.
 */
function quiet_notice_label( $level ) {
	$labels = array(
		'success' => __( '成功', 'quiet' ),
		'warning' => __( '警告', 'quiet' ),
		'error'   => __( '错误', 'quiet' ),
		'info'    => __( '提醒', 'quiet' ),
	);
	return isset( $labels[ $level ] ) ? $labels[ $level ] : $labels['info'];
}

/**
 * Render a notice box (shared by the shortcode and the login screen).
 */
function quiet_render_notice( $level, $title, $body_html ) {
	$levels = array( 'success', 'warning', 'error', 'info' );
	if ( ! in_array( $level, $levels, true ) ) {
		$level = 'info';
	}
	if ( '' === $title ) {
		$title = quiet_notice_label( $level );
	}
	$out  = '<div class="quiet-notice quiet-notice--' . esc_attr( $level ) . '">';
	$out .= '<div class="quiet-notice-head"><span class="quiet-notice-icon">' . quiet_notice_icon( $level ) . '</span>';
	$out .= '<span class="quiet-notice-title">' . esc_html( $title ) . '</span></div>';
	$out .= '<div class="quiet-notice-body">' . $body_html . '</div></div>';
	return $out;
}

/**
 * Shortcode for the classic editor:
 * [quiet_notice level="warning" title="注意"]内容[/quiet_notice]
 */
function quiet_notice_shortcode( $atts, $content = '' ) {
	$a = shortcode_atts(
		array(
			'level' => 'success',
			'title' => '',
		),
		$atts,
		'quiet_notice'
	);
	return quiet_render_notice( $a['level'], $a['title'], wp_kses_post( do_shortcode( $content ) ) );
}
add_shortcode( 'quiet_notice', 'quiet_notice_shortcode' );

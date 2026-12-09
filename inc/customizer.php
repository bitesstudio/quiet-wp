<?php
/**
 * Customizer: header button, home intro/cards, floating card.
 *
 * @package Quiet
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default values shared by controls and front-end.
 */
function quiet_defaults() {
	return array(
		'quiet_show_login'       => true,
		'quiet_header_btn_text'  => '',
		'quiet_header_btn_url'   => '',
		'quiet_home_intro'       => '',
		'quiet_card1_title'      => __( '文章归档', 'quiet' ),
		'quiet_card1_desc'       => __( '按时间顺序浏览全部文章。', 'quiet' ),
		'quiet_card1_url'        => '',
		'quiet_card2_title'      => __( '分类浏览', 'quiet' ),
		'quiet_card2_desc'       => __( '按主题快速找到感兴趣的内容。', 'quiet' ),
		'quiet_card2_url'        => '',
		'quiet_float_enable'     => false,
		'quiet_float_title'      => '',
		'quiet_float_sub'        => __( '推荐', 'quiet' ),
		'quiet_float_text'       => '',
		'quiet_float_url'        => '',
		'quiet_float_image'      => '',
		'quiet_color_scheme'     => 'auto',
		'quiet_memorial'         => false,
		'quiet_login_image'      => '',
		'quiet_login_privacy'    => '',
		'quiet_login_terms'      => '',
		'quiet_login_copyright'  => '',
		'quiet_sso_enable'     => false,
		'quiet_sso_url'        => '',
		'quiet_sso_label'      => '',
		'quiet_sso_only'       => false,
	);
}

/**
 * Get a theme mod with the shared default.
 */
function quiet_mod( $key ) {
	$defaults = quiet_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( $key, $default );
}

/**
 * Sanitize checkbox.
 */
function quiet_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Register panels.
 */
function quiet_customize_register( $wp_customize ) {
	$d = quiet_defaults();

	/* ---- General: appearance & memorial ---- */
	$wp_customize->add_section(
		'quiet_general',
		array(
			'title'    => __( 'Quiet · 通用', 'quiet' ),
			'priority' => 29,
		)
	);

	$wp_customize->add_setting(
		'quiet_color_scheme',
		array(
			'default'           => $d['quiet_color_scheme'],
			'sanitize_callback' => 'sanitize_key',
		)
	);
	$wp_customize->add_control(
		'quiet_color_scheme',
		array(
			'label'       => __( '默认外观', 'quiet' ),
			'description' => __( '访客仍可用头部的月亮 / 太阳按钮自行切换，选择会记住。', 'quiet' ),
			'section'     => 'quiet_general',
			'type'        => 'select',
			'choices'     => array(
				'auto'  => __( '跟随系统', 'quiet' ),
				'light' => __( '浅色', 'quiet' ),
				'dark'  => __( '深色', 'quiet' ),
			),
		)
	);

	$wp_customize->add_setting(
		'quiet_memorial',
		array(
			'default'           => $d['quiet_memorial'],
			'sanitize_callback' => 'quiet_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'quiet_memorial',
		array(
			'label'       => __( '纪念模式', 'quiet' ),
			'description' => __( '全站置灰（含登录页）。仅在需要时手动开启。', 'quiet' ),
			'section'     => 'quiet_general',
			'type'        => 'checkbox',
		)
	);

	/* ---- Login page ---- */
	$wp_customize->add_section(
		'quiet_login',
		array(
			'title'       => __( 'Quiet · 登录页', 'quiet' ),
			'description' => __( '左侧配图、协议链接、底部版权与外部 SSO 入口。', 'quiet' ),
			'priority'    => 33,
		)
	);

	$wp_customize->add_setting(
		'quiet_login_image',
		array(
			'default'           => $d['quiet_login_image'],
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'quiet_login_image',
			array(
				'label'       => __( '左侧配图', 'quiet' ),
				'description' => __( '留空则显示站点名称与副标题。', 'quiet' ),
				'section'     => 'quiet_login',
			)
		)
	);

	$wp_customize->add_setting(
		'quiet_login_privacy',
		array(
			'default'           => $d['quiet_login_privacy'],
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'quiet_login_privacy',
		array(
			'label'       => __( '隐私政策链接', 'quiet' ),
			'description' => __( '留空则不显示。', 'quiet' ),
			'section'     => 'quiet_login',
			'type'        => 'url',
		)
	);

	$wp_customize->add_setting(
		'quiet_login_terms',
		array(
			'default'           => $d['quiet_login_terms'],
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'quiet_login_terms',
		array(
			'label'       => __( '服务条款链接', 'quiet' ),
			'description' => __( '留空则不显示。', 'quiet' ),
			'section'     => 'quiet_login',
			'type'        => 'url',
		)
	);

	$wp_customize->add_setting(
		'quiet_login_copyright',
		array(
			'default'           => $d['quiet_login_copyright'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'quiet_login_copyright',
		array(
			'label'       => __( '登录页版权文字', 'quiet' ),
			'description' => __( '留空则使用「© 年份 站点名. All rights reserved.」', 'quiet' ),
			'section'     => 'quiet_login',
			'type'        => 'text',
		)
	);

	/* ---- Login page: external SSO ---- */
	$wp_customize->add_setting(
		'quiet_sso_enable',
		array(
			'default'           => $d['quiet_sso_enable'],
			'sanitize_callback' => 'quiet_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'quiet_sso_enable',
		array(
			'label'       => __( '启用外部 SSO 按钮', 'quiet' ),
			'description' => __( '在登录卡片显示跳转按钮，配合 Authelia 等 OIDC / SSO 系统；认证仍在对方站点完成。', 'quiet' ),
			'section'     => 'quiet_login',
			'type'        => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'quiet_sso_url',
		array(
			'default'           => $d['quiet_sso_url'],
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'quiet_sso_url',
		array(
			'label'       => __( 'SSO 登录地址', 'quiet' ),
			'description' => __( 'Authelia 门户或 OIDC 插件的登录起始链接；留空则不显示按钮。', 'quiet' ),
			'section'     => 'quiet_login',
			'type'        => 'url',
		)
	);

	$wp_customize->add_setting(
		'quiet_sso_label',
		array(
			'default'           => $d['quiet_sso_label'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'quiet_sso_label',
		array(
			'label'       => __( 'SSO 按钮文字', 'quiet' ),
			'description' => __( '留空则使用「使用 SSO 登录」。', 'quiet' ),
			'section'     => 'quiet_login',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'quiet_sso_only',
		array(
			'default'           => $d['quiet_sso_only'],
			'sanitize_callback' => 'quiet_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'quiet_sso_only',
		array(
			'label'       => __( '隐藏本地邮箱 / 密码表单', 'quiet' ),
			'description' => __( '仅保留 SSO 入口，适合全站统一 SSO；需要本地登录时请关闭此项。仅在 SSO 按钮实际显示时生效。', 'quiet' ),
			'section'     => 'quiet_login',
			'type'        => 'checkbox',
		)
	);

	/* ---- Header ---- */
	$wp_customize->add_section(
		'quiet_header',
		array(
			'title'    => __( 'Quiet · 头部', 'quiet' ),
			'priority' => 30,
		)
	);

	$wp_customize->add_setting(
		'quiet_show_login',
		array(
			'default'           => $d['quiet_show_login'],
			'sanitize_callback' => 'quiet_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'quiet_show_login',
		array(
			'label'   => __( '显示登录 / 控制台入口', 'quiet' ),
			'section' => 'quiet_header',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'quiet_header_btn_text',
		array(
			'default'           => $d['quiet_header_btn_text'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'quiet_header_btn_text',
		array(
			'label'   => __( '黑色按钮文字', 'quiet' ),
			'section' => 'quiet_header',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'quiet_header_btn_url',
		array(
			'default'           => $d['quiet_header_btn_url'],
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'quiet_header_btn_url',
		array(
			'label'       => __( '黑色按钮链接', 'quiet' ),
			'description' => __( '留空则隐藏按钮。', 'quiet' ),
			'section'     => 'quiet_header',
			'type'        => 'url',
		)
	);

	/* ---- Home ---- */
	$wp_customize->add_section(
		'quiet_home',
		array(
			'title'       => __( 'Quiet · 首页', 'quiet' ),
			'description' => __( '首页顶部的简介与两张卡片。', 'quiet' ),
			'priority'    => 31,
		)
	);

	$wp_customize->add_setting(
		'quiet_home_intro',
		array(
			'default'           => $d['quiet_home_intro'],
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'quiet_home_intro',
		array(
			'label'       => __( '首页简介', 'quiet' ),
			'description' => __( '留空则使用「设置 → 常规」中的副标题。', 'quiet' ),
			'section'     => 'quiet_home',
			'type'        => 'textarea',
		)
	);

	$cards = array(
		1 => __( '卡片一（左）', 'quiet' ),
		2 => __( '卡片二（右）', 'quiet' ),
	);
	foreach ( $cards as $i => $label ) {
		$wp_customize->add_setting(
			'quiet_card' . $i . '_title',
			array(
				'default'           => $d[ 'quiet_card' . $i . '_title' ],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'quiet_card' . $i . '_title',
			array(
				'label'   => $label . ' · ' . __( '标题', 'quiet' ),
				'section' => 'quiet_home',
				'type'    => 'text',
			)
		);

		$wp_customize->add_setting(
			'quiet_card' . $i . '_desc',
			array(
				'default'           => $d[ 'quiet_card' . $i . '_desc' ],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'quiet_card' . $i . '_desc',
			array(
				'label'   => $label . ' · ' . __( '描述', 'quiet' ),
				'section' => 'quiet_home',
				'type'    => 'text',
			)
		);

		$wp_customize->add_setting(
			'quiet_card' . $i . '_url',
			array(
				'default'           => $d[ 'quiet_card' . $i . '_url' ],
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			'quiet_card' . $i . '_url',
			array(
				'label'       => $label . ' · ' . __( '链接', 'quiet' ),
				'description' => ( 1 === $i )
					? __( '留空则自动链接到文章页。', 'quiet' )
					: __( '留空则标题不可点击，仅保留分类标签。', 'quiet' ),
				'section'     => 'quiet_home',
				'type'        => 'url',
			)
		);
	}

	/* ---- Floating card ---- */
	$wp_customize->add_section(
		'quiet_float',
		array(
			'title'       => __( 'Quiet · 浮动卡片', 'quiet' ),
			'description' => __( '右下角的推荐卡片，适合放公告、赞助或社交入口。宽屏显示，可关闭。', 'quiet' ),
			'priority'    => 32,
		)
	);

	$wp_customize->add_setting(
		'quiet_float_enable',
		array(
			'default'           => $d['quiet_float_enable'],
			'sanitize_callback' => 'quiet_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'quiet_float_enable',
		array(
			'label'   => __( '启用浮动卡片', 'quiet' ),
			'section' => 'quiet_float',
			'type'    => 'checkbox',
		)
	);

	$float_fields = array(
		'quiet_float_title' => array( __( '标题', 'quiet' ), 'text', 'sanitize_text_field' ),
		'quiet_float_sub'   => array( __( '副标题（如：推荐 / 公告）', 'quiet' ), 'text', 'sanitize_text_field' ),
		'quiet_float_text'  => array( __( '内容', 'quiet' ), 'textarea', 'sanitize_textarea_field' ),
		'quiet_float_url'   => array( __( '链接（可选）', 'quiet' ), 'url', 'esc_url_raw' ),
	);
	foreach ( $float_fields as $key => $conf ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $d[ $key ],
				'sanitize_callback' => $conf[2],
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => $conf[0],
				'section' => 'quiet_float',
				'type'    => $conf[1],
			)
		);
	}

	$wp_customize->add_setting(
		'quiet_float_image',
		array(
			'default'           => $d['quiet_float_image'],
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'quiet_float_image',
			array(
				'label'   => __( '卡片图标（可选）', 'quiet' ),
				'section' => 'quiet_float',
			)
		)
	);
}
add_action( 'customize_register', 'quiet_customize_register' );

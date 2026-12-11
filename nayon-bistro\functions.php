<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function nayon_bistro_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array(
		'primary' => __( 'Primary Navigation', 'nayon-bistro' ),
		'footer'  => __( 'Footer Navigation', 'nayon-bistro' ),
	) );
}
add_action( 'after_setup_theme', 'nayon_bistro_setup' );

function nayon_bistro_assets() {
	wp_enqueue_style( 'nayon-bistro-main', get_template_directory_uri() . '/assets/css/bistro.css', array(), '1.0.0' );
	wp_enqueue_script( 'nayon-bistro-js', get_template_directory_uri() . '/assets/js/bistro.js', array(), '1.0.0', true );
	$accent = sanitize_hex_color( get_theme_mod( 'bistro_accent_color', '#d97706' ) );
	wp_add_inline_style( 'nayon-bistro-main', ":root{--bistro-accent:{$accent};}" );
}
add_action( 'wp_enqueue_scripts', 'nayon_bistro_assets' );

function nayon_bistro_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'bistro_ux_section', array(
		'title'    => __( 'Bistro Theme Settings (CO3 UX)', 'nayon-bistro' ),
		'priority' => 30,
	) );

	$wp_customize->add_setting( 'bistro_hero_title', array(
		'default'           => 'Saffron & Ember — Artisan Kitchen',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'bistro_hero_title', array(
		'label'   => __( 'Hero Headline', 'nayon-bistro' ),
		'section' => 'bistro_ux_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'bistro_accent_color', array(
		'default'           => '#d97706',
		'sanitize_callback' => 'sanitize_hex_color',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'bistro_accent_color', array(
		'label'   => __( 'Accent Color', 'nayon-bistro' ),
		'section' => 'bistro_ux_section',
	) ) );

	$wp_customize->add_setting( 'bistro_open_hours', array(
		'default'           => 'Open Daily: 11:00 AM — 11:00 PM',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'bistro_open_hours', array(
		'label'   => __( 'Opening Hours', 'nayon-bistro' ),
		'section' => 'bistro_ux_section',
		'type'    => 'text',
	) );
}
add_action( 'customize_register', 'nayon_bistro_customize_register' );

<?php
/**
 * Theme Customizer settings — contact info, socials, hero content.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function deliya_customize_register( $wp_customize ) {

	$wp_customize->add_panel( 'deliya_site_options', array(
		'title'    => 'Deliya Studio Settings',
		'priority' => 30,
	) );

	// --- Contact section ---
	$wp_customize->add_section( 'deliya_contact', array(
		'title' => 'Contact Info',
		'panel' => 'deliya_site_options',
	) );

	$fields = array(
		'deliya_phone'     => array( 'label' => 'Phone Number', 'default' => '+94 77 123 4567' ),
		'deliya_whatsapp'  => array( 'label' => 'WhatsApp Number (digits only, with country code)', 'default' => '94771234567' ),
		'deliya_email'     => array( 'label' => 'Email Address', 'default' => 'hello@deliyastudio.com' ),
		'deliya_address'   => array( 'label' => 'Studio Address', 'default' => 'Colombo, Sri Lanka' ),
		'deliya_facebook'  => array( 'label' => 'Facebook URL', 'default' => '' ),
		'deliya_instagram' => array( 'label' => 'Instagram URL', 'default' => '' ),
		'deliya_tiktok'    => array( 'label' => 'TikTok URL', 'default' => '' ),
		'deliya_youtube'   => array( 'label' => 'YouTube URL', 'default' => '' ),
	);

	foreach ( $fields as $id => $args ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $args['default'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $args['label'],
			'section' => 'deliya_contact',
			'type'    => 'text',
		) );
	}

	// --- Hero section ---
	$wp_customize->add_section( 'deliya_hero', array(
		'title' => 'Homepage Hero',
		'panel' => 'deliya_site_options',
	) );

	$wp_customize->add_setting( 'deliya_hero_eyebrow', array(
		'default'           => 'Deliya Studio',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'deliya_hero_eyebrow', array(
		'label'   => 'Eyebrow Text',
		'section' => 'deliya_hero',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'deliya_hero_title', array(
		'default'           => 'Your Graduation.\nFrozen in Frame.',
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'deliya_hero_title', array(
		'label'       => 'Hero Title (use \\n for a line break)',
		'section'     => 'deliya_hero',
		'type'        => 'textarea',
	) );

	$wp_customize->add_setting( 'deliya_hero_subtitle', array(
		'default'           => 'Deliya Studio captures graduation ceremonies, university batch photos, and life\'s biggest milestones with cinematic style.',
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'deliya_hero_subtitle', array(
		'label'   => 'Hero Subtitle',
		'section' => 'deliya_hero',
		'type'    => 'textarea',
	) );

	for ( $i = 1; $i <= 3; $i++ ) {
		$wp_customize->add_setting( "deliya_hero_image_$i", array(
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "deliya_hero_image_$i", array(
			'label'   => "Hero Background Image $i",
			'section' => 'deliya_hero',
		) ) );
	}
}
add_action( 'customize_register', 'deliya_customize_register' );

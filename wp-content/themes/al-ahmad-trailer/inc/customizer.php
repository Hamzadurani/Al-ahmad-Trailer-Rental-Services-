<?php
/**
 * Theme Customizer settings.
 *
 * @package Al_Ahmad_Trailer
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function aat_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'aat_contact', array(
		'title'    => __( 'Contact Information', 'al-ahmad-trailer' ),
		'priority' => 30,
	) );

	$fields = array(
		'phone'            => array( 'label' => __( 'Phone Number', 'al-ahmad-trailer' ), 'default' => '+971505221127' ),
		'whatsapp'         => array( 'label' => __( 'WhatsApp Number', 'al-ahmad-trailer' ), 'default' => '971505221127' ),
		'email'            => array( 'label' => __( 'Email Address', 'al-ahmad-trailer' ), 'default' => 'alahmadtrailers@gmail.com' ),
		'address'          => array( 'label' => __( 'Office Address', 'al-ahmad-trailer' ), 'default' => 'Musaffah Industrial Area, Abu Dhabi, UAE', 'type' => 'textarea' ),
		'office_timing'    => array( 'label' => __( 'Office Timing', 'al-ahmad-trailer' ), 'default' => '24/7 Available' ),
		'google_map_embed' => array( 'label' => __( 'Google Map Embed URL', 'al-ahmad-trailer' ), 'default' => 'https://maps.google.com/maps?q=Musaffah+Industrial+Area,+Abu+Dhabi,+United+Arab+Emirates&hl=en&z=14&ie=UTF8&iwloc=&output=embed', 'type' => 'textarea' ),
		'meta_description' => array( 'label' => __( 'Default Meta Description', 'al-ahmad-trailer' ), 'default' => 'Professional trailer, crane and pickup rental services across Abu Dhabi, Dubai and all UAE.', 'type' => 'textarea' ),
		'hero_headline'    => array( 'label' => __( 'Hero Headline', 'al-ahmad-trailer' ), 'default' => 'Reliable Trailer Rental Services in Abu Dhabi & Across UAE' ),
		'hero_subheading'  => array( 'label' => __( 'Hero Subheading', 'al-ahmad-trailer' ), 'default' => 'Professional transportation solutions for construction companies, industrial projects, logistics companies and heavy equipment movement.', 'type' => 'textarea' ),
	);

	foreach ( $fields as $key => $field ) {
		$setting_id = 'aat_' . $key;
		$wp_customize->add_setting( $setting_id, array(
			'default'           => $field['default'],
			'sanitize_callback' => ( 'textarea' === ( $field['type'] ?? 'text' ) ) ? 'sanitize_textarea_field' : 'sanitize_text_field',
			'transport'         => 'refresh',
		) );

		$wp_customize->add_control( $setting_id, array(
			'label'   => $field['label'],
			'section' => 'aat_contact',
			'type'    => $field['type'] ?? 'text',
		) );
	}

	$wp_customize->add_setting( 'aat_hero_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'aat_hero_image', array(
		'label'   => __( 'Hero Background Image', 'al-ahmad-trailer' ),
		'section' => 'aat_contact',
	) ) );

	// Stats section.
	$wp_customize->add_section( 'aat_stats', array(
		'title'    => __( 'Statistics', 'al-ahmad-trailer' ),
		'priority' => 31,
	) );

	$stats = array(
		'stat_jobs'    => array( 'label' => __( 'Completed Jobs', 'al-ahmad-trailer' ), 'default' => '5000' ),
		'stat_clients' => array( 'label' => __( 'Happy Clients', 'al-ahmad-trailer' ), 'default' => '1000' ),
		'stat_support' => array( 'label' => __( 'Support Label', 'al-ahmad-trailer' ), 'default' => '24/7' ),
		'stat_fleet'   => array( 'label' => __( 'Fleet Count', 'al-ahmad-trailer' ), 'default' => '100' ),
	);

	foreach ( $stats as $key => $stat ) {
		$wp_customize->add_setting( 'aat_' . $key, array(
			'default'           => $stat['default'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'aat_' . $key, array(
			'label'   => $stat['label'],
			'section' => 'aat_stats',
		) );
	}
}
add_action( 'customize_register', 'aat_customize_register' );

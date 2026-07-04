<?php
/**
 * Contact page data helpers.
 *
 * @package Al_Ahmad_Trailer
 */

defined( 'ABSPATH' ) || exit;

/**
 * Quick contact channels for the contact page.
 *
 * @return array
 */
function aat_get_contact_channels() {
	$phone     = aat_get_phone();
	$phone_raw = preg_replace( '/[^0-9+]/', '', $phone );
	$whatsapp  = aat_get_whatsapp();
	$email     = aat_get_email();

	return array(
		array(
			'icon'  => 'phone',
			'title' => __( 'Call Us', 'al-ahmad-trailer' ),
			'value' => $phone,
			'desc'  => __( 'Speak directly with our operations team.', 'al-ahmad-trailer' ),
			'url'   => 'tel:' . $phone_raw,
			'cta'   => __( 'Call Now', 'al-ahmad-trailer' ),
		),
		array(
			'icon'  => 'whatsapp',
			'title' => 'WhatsApp',
			'value' => $phone,
			'desc'  => __( 'Fast replies for quotes and dispatch.', 'al-ahmad-trailer' ),
			'url'   => 'https://wa.me/' . $whatsapp . '?text=' . rawurlencode( __( 'Hello, I would like to inquire about Al Ahmad Trailer Rental Services.', 'al-ahmad-trailer' ) ),
			'cta'   => __( 'Message Us', 'al-ahmad-trailer' ),
			'external' => true,
		),
		array(
			'icon'  => 'email',
			'title' => __( 'Email', 'al-ahmad-trailer' ),
			'value' => $email,
			'desc'  => __( 'Send project details and documents.', 'al-ahmad-trailer' ),
			'url'   => 'mailto:' . $email,
			'cta'   => __( 'Send Email', 'al-ahmad-trailer' ),
		),
		array(
			'icon'  => 'calendar',
			'title' => __( 'Get a Quote', 'al-ahmad-trailer' ),
			'value' => __( 'Free & Fast', 'al-ahmad-trailer' ),
			'desc'  => __( 'Detailed rental quote within 1 hour.', 'al-ahmad-trailer' ),
			'url'   => aat_get_quote_url(),
			'cta'   => __( 'Request Quote', 'al-ahmad-trailer' ),
		),
	);
}

/**
 * Office details for contact sidebar.
 *
 * @return array
 */
function aat_get_contact_office_details() {
	return array(
		array(
			'icon'  => 'location',
			'label' => __( 'Office Address', 'al-ahmad-trailer' ),
			'value' => aat_get_option( 'address', 'Musaffah Industrial Area, Abu Dhabi, UAE' ),
		),
		array(
			'icon'  => 'clock',
			'label' => __( 'Office Timing', 'al-ahmad-trailer' ),
			'value' => aat_get_option( 'office_timing', '24/7 Available' ),
		),
		array(
			'icon'  => 'phone',
			'label' => __( 'Phone', 'al-ahmad-trailer' ),
			'value' => aat_get_phone(),
			'link'  => 'tel:' . preg_replace( '/[^0-9+]/', '', aat_get_phone() ),
		),
		array(
			'icon'  => 'email',
			'label' => __( 'Email', 'al-ahmad-trailer' ),
			'value' => aat_get_email(),
			'link'  => 'mailto:' . aat_get_email(),
		),
	);
}

/**
 * Service areas shown on contact page.
 *
 * @return array
 */
function aat_get_contact_service_areas() {
	return array(
		__( 'Abu Dhabi', 'al-ahmad-trailer' ),
		__( 'Musaffah', 'al-ahmad-trailer' ),
		__( 'ICAD', 'al-ahmad-trailer' ),
		__( 'KIZAD', 'al-ahmad-trailer' ),
		__( 'Al Ain', 'al-ahmad-trailer' ),
		__( 'Dubai', 'al-ahmad-trailer' ),
		__( 'Sharjah', 'al-ahmad-trailer' ),
		__( 'Across UAE', 'al-ahmad-trailer' ),
	);
}

/**
 * Contact page FAQs.
 *
 * @return array
 */
function aat_get_contact_faqs() {
	return array(
		array(
			'q' => __( 'How quickly will you respond to my inquiry?', 'al-ahmad-trailer' ),
			'a' => __( 'Our team typically responds within 1 hour during business hours. For urgent trailer, crane or recovery requests, call or WhatsApp us for immediate assistance — we are available 24/7.', 'al-ahmad-trailer' ),
		),
		array(
			'q' => __( 'What details should I include when contacting you?', 'al-ahmad-trailer' ),
			'a' => __( 'Please share your location, type of service required (trailer, crane, pickup, recovery), cargo or equipment details, weight/dimensions if available, and preferred rental duration. This helps us provide an accurate quote faster.', 'al-ahmad-trailer' ),
		),
		array(
			'q' => __( 'Do you provide emergency dispatch?', 'al-ahmad-trailer' ),
			'a' => __( 'Yes. We offer 24/7 emergency trailer, crane, pickup and recovery vehicle dispatch across Abu Dhabi and the UAE for breakdowns, urgent project mobilization and time-critical transport.', 'al-ahmad-trailer' ),
		),
		array(
			'q' => __( 'Can I visit your office in Musaffah?', 'al-ahmad-trailer' ),
			'a' => __( 'Yes. You are welcome to visit our Musaffah office. We recommend calling ahead so our team can assist you with fleet availability and rental requirements on arrival.', 'al-ahmad-trailer' ),
		),
		array(
			'q' => __( 'Which rental services can I inquire about?', 'al-ahmad-trailer' ),
			'a' => __( 'You can contact us for flatbed and lowbed trailer rental, mobile crane rental (25–250 ton), pickup rental, forklift rental, recovery vehicle rental, and heavy equipment transportation across the UAE.', 'al-ahmad-trailer' ),
		),
	);
}

/**
 * Trust highlights for contact page.
 *
 * @return array
 */
function aat_get_contact_trust_points() {
	return array(
		__( 'Licensed & Insured Fleet', 'al-ahmad-trailer' ),
		__( 'Certified Crane Operators', 'al-ahmad-trailer' ),
		__( '24/7 Emergency Support', 'al-ahmad-trailer' ),
		__( 'Competitive Rental Rates', 'al-ahmad-trailer' ),
	);
}

/**
 * Default Google Maps embed for Musaffah office.
 *
 * @return string
 */
function aat_get_contact_map_embed_default() {
	return 'https://maps.google.com/maps?q=Musaffah+Industrial+Area,+Abu+Dhabi,+United+Arab+Emirates&hl=en&z=14&ie=UTF8&iwloc=&output=embed';
}

/**
 * Google Maps embed URL for the contact page.
 *
 * @return string
 */
function aat_get_contact_map_embed_url() {
	$legacy_embeds = array(
		'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3638.0!2d54.3773!3d24.4539!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sAbu%20Dhabi!5e0!3m2!1sen!2sae!4v1',
	);
	$embed = aat_get_option( 'google_map_embed', aat_get_contact_map_embed_default() );

	if ( in_array( $embed, $legacy_embeds, true ) ) {
		return aat_get_contact_map_embed_default();
	}

	return $embed ? $embed : aat_get_contact_map_embed_default();
}

/**
 * Contact page map location details.
 *
 * @return array
 */
function aat_get_contact_map_location() {
	$address = aat_get_option( 'address', 'Musaffah Industrial Area, Abu Dhabi, UAE' );
	$query   = rawurlencode( $address );

	return array(
		'address'         => $address,
		'area'            => __( 'Musaffah Industrial Area', 'al-ahmad-trailer' ),
		'city'            => __( 'Abu Dhabi, UAE', 'al-ahmad-trailer' ),
		'timing'          => aat_get_option( 'office_timing', '24/7 Available' ),
		'phone'           => aat_get_phone(),
		'phone_link'      => 'tel:' . preg_replace( '/[^0-9+]/', '', aat_get_phone() ),
		'embed_url'       => aat_get_contact_map_embed_url(),
		'directions_url'  => 'https://www.google.com/maps/dir/?api=1&destination=' . $query,
		'maps_url'        => 'https://www.google.com/maps/search/?api=1&query=' . $query,
		'nearby'          => array(
			__( 'Musaffah M-37', 'al-ahmad-trailer' ),
			__( 'ICAD', 'al-ahmad-trailer' ),
			__( 'Mussafah Sanaiya', 'al-ahmad-trailer' ),
		),
	);
}

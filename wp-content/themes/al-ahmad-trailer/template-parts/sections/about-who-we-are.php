<?php
/**
 * Who We Are – editorial split layout.
 *
 * @package Al_Ahmad_Trailer
 */

$pillars = array(
	array( 'icon' => 'certificate', 'text' => __( 'Licensed & Compliant', 'al-ahmad-trailer' ) ),
	array( 'icon' => 'shield', 'text' => __( 'Safety First', 'al-ahmad-trailer' ) ),
	array( 'icon' => 'support', 'text' => __( '24/7 Dispatch', 'al-ahmad-trailer' ) ),
	array( 'icon' => 'location', 'text' => __( 'Abu Dhabi Wide', 'al-ahmad-trailer' ) ),
);
?>
<section class="aat-who-edit aat-section" id="who-we-are" aria-labelledby="aat-who-edit-heading">
	<div class="aat-container">
		<div class="aat-who-edit-wrap aat-fade-up">
			<aside class="aat-who-edit-aside">
				<span class="aat-who-edit-label"><?php esc_html_e( 'Who We Are', 'al-ahmad-trailer' ); ?></span>
				<h2 id="aat-who-edit-heading">
					<?php esc_html_e( 'Abu Dhabi\'s Trusted', 'al-ahmad-trailer' ); ?>
					<em><?php esc_html_e( 'Transport Partner', 'al-ahmad-trailer' ); ?></em>
				</h2>
				<ul class="aat-who-edit-metrics">
					<li><strong>15+</strong><span><?php esc_html_e( 'Years', 'al-ahmad-trailer' ); ?></span></li>
					<li><strong>100+</strong><span><?php esc_html_e( 'Fleet', 'al-ahmad-trailer' ); ?></span></li>
					<li><strong>24/7</strong><span><?php esc_html_e( 'Support', 'al-ahmad-trailer' ); ?></span></li>
				</ul>
			</aside>

			<div class="aat-who-edit-body">
				<div class="aat-who-edit-copy">
					<p class="aat-who-edit-lead">
						<?php esc_html_e( 'Al Ahmad Trailer Rental Services is a professional transportation and heavy equipment rental company based in Abu Dhabi. We support construction firms, industrial operators and logistics teams with reliable trailer, crane and pickup solutions.', 'al-ahmad-trailer' ); ?>
					</p>
					<p><?php esc_html_e( 'From Musaffah and ICAD to Khalifa City, Shahama, Ruwais and Al Ain — our certified drivers and modern fleet keep your projects moving. Every vehicle is licensed, insured and maintained to the highest standards.', 'al-ahmad-trailer' ); ?>
					<p><?php esc_html_e( 'Flatbed, mobile crane or pickup — we mobilize fast with transparent pricing and dedicated account support.', 'al-ahmad-trailer' ); ?>
					</p>
				</div>
				<div class="aat-who-edit-pillars">
					<?php foreach ( $pillars as $i => $pillar ) : ?>
						<span class="aat-who-edit-pillar aat-stagger" style="--delay: <?php echo esc_attr( $i * 0.06 ); ?>s;">
							<?php echo aat_icon( $pillar['icon'], 16 ); // phpcs:ignore ?>
							<?php echo esc_html( $pillar['text'] ); ?>
						</span>
					<?php endforeach; ?>
				</div>
				<div class="aat-who-edit-actions">
					<a href="<?php echo esc_url( aat_get_quote_url() ); ?>" class="aat-btn aat-btn-primary"><?php esc_html_e( 'Get a Quote', 'al-ahmad-trailer' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="aat-btn aat-btn-outline"><?php esc_html_e( 'Contact Us', 'al-ahmad-trailer' ); ?></a>
				</div>
			</div>
		</div>
	</div>
</section>

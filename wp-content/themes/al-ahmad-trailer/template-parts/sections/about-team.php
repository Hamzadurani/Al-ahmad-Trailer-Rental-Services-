<?php
/**
 * Meet Our Team – About page.
 *
 * @package Al_Ahmad_Trailer
 */

$team = aat_get_team_members();
?>
<section class="aat-team-edit aat-section" id="meet-our-team" aria-labelledby="aat-team-edit-heading">
	<div class="aat-container">
		<div class="aat-team-edit-head aat-fade-up">
			<span class="aat-team-edit-tag"><?php esc_html_e( 'Meet Our Team', 'al-ahmad-trailer' ); ?></span>
			<h2 id="aat-team-edit-heading"><?php esc_html_e( 'The People Behind Your Project Success', 'al-ahmad-trailer' ); ?></h2>
			<p><?php esc_html_e( 'Experienced professionals dedicated to fast dispatch, safe operations and exceptional service across Abu Dhabi.', 'al-ahmad-trailer' ); ?></p>
		</div>

		<div class="aat-team-edit-grid">
			<?php foreach ( $team as $i => $member ) : ?>
				<article
					class="aat-team-edit-card aat-fade-up aat-stagger"
					style="--delay: <?php echo esc_attr( ( $i % 3 ) * 0.08 ); ?>s;"
				>
					<?php
					$photo_classes = array( 'aat-team-edit-photo' );
					if ( ! empty( $member['photo_fit'] ) && 'contain' === $member['photo_fit'] ) {
						$photo_classes[] = 'aat-team-edit-photo--contain';
					}
					if ( ! empty( $member['photo_modifier'] ) ) {
						$photo_classes[] = 'aat-team-edit-photo--' . sanitize_html_class( $member['photo_modifier'] );
					}
					?>
					<div class="<?php echo esc_attr( implode( ' ', $photo_classes ) ); ?>">
						<img
							src="<?php echo esc_url( $member['image'] ); ?>"
							alt="<?php echo esc_attr( $member['name'] ); ?>"
							loading="lazy"
							width="400"
							height="400"
						>
						<span class="aat-team-edit-photo-ring" aria-hidden="true"></span>
					</div>
					<div class="aat-team-edit-info">
						<h3><?php echo esc_html( $member['name'] ); ?></h3>
						<span class="aat-team-edit-role"><?php echo esc_html( $member['role'] ); ?></span>
						<a
							href="<?php echo esc_url( $member['whatsapp'] ); ?>"
							class="aat-team-edit-wa"
							target="_blank"
							rel="noopener noreferrer"
						>
							<?php echo aat_icon( 'whatsapp', 18 ); // phpcs:ignore ?>
							<?php esc_html_e( 'WhatsApp', 'al-ahmad-trailer' ); ?>
						</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

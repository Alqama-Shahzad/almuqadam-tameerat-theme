<?php
/**
 * Homepage Section 02: Institutional Trusted By Logo Grid (Editorial, Mobile-First, Zero Lag)
 *
 * @package AlMuqadamTameerat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$clients_query = new WP_Query(
	array(
		'post_type'      => 'amt_client',
		'posts_per_page' => 12,
		'post_status'    => 'publish',
		'orderby'        => 'menu_order date',
		'order'          => 'ASC',
	)
);

$clients = array();
if ( $clients_query->have_posts() ) {
	while ( $clients_query->have_posts() ) {
		$clients_query->the_post();
		$logo      = get_the_post_thumbnail_url( get_the_ID(), 'medium' );
		$clients[] = array(
			'name'   => get_the_title(),
			'sector' => get_post_meta( get_the_ID(), '_amt_client_sector', true ) ?: 'Institutional Client',
			'logo'   => $logo ?: AMT_THEME_URI . '/assets/images/clients/mes-logo.png',
		);
	}
	wp_reset_postdata();
} else {
	foreach ( amt_get_seed_clients_data() as $c ) {
		$clients[] = array(
			'name'   => $c['name'],
			'sector' => $c['sector'],
			'logo'   => AMT_THEME_URI . '/assets/images/' . $c['logo'],
		);
	}
}
?>
<section class="clients-strip" aria-label="<?php esc_attr_e( 'Trusted By National and Defense Institutions', 'almuqadam-tameerat' ); ?>">
	<div class="container">
		<div class="clients-bar-head">
			<div class="clients-title-group">
				<?php echo amt_icon( 'award', 'amt-icon amt-icon--sm accent-text' ); ?>
				<span class="mono-label">TRUSTED BY NATIONAL &amp; DEFENSE INSTITUTIONS</span>
			</div>
			<span class="mono-label muted">EXECUTED CONTRACTS ACROSS PAKISTAN</span>
		</div>

		<div class="clients-editorial-grid">
			<?php foreach ( $clients as $client ) : ?>
				<div class="client-cell">
					<div class="client-crest">
						<img src="<?php echo esc_url( $client['logo'] ); ?>" alt="<?php echo esc_attr( $client['name'] . ' official emblem' ); ?>" loading="lazy" width="60" height="60" />
					</div>
					<span class="client-cell-name"><?php echo esc_html( $client['name'] ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

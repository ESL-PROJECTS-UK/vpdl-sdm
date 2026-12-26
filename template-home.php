<?php
/*
Template Name: Front Page
*/

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$brand    = vpdl_sdm_brand_info();
$pulse    = vpdl_sdm_pulse_urls();
$img_base = get_stylesheet_directory_uri() . '/assets/img/';
$logo_url = $img_base . 'logo.png';

$scopes = array(
	array( 'title' => 'Steel Beam & Padstone', 'sub' => 'Load-bearing wall removals' ),
	array( 'title' => 'Loft Structural Steel', 'sub' => 'Cranked ridge & floor joists' ),
	array( 'title' => 'Foundation & Raft', 'sub' => 'Trench fill & piled ground' ),
	array( 'title' => 'Building Control Pack', 'sub' => 'Full Eurocode calculations' ),
);

$packages = array(
	array( 'tag' => 'EUROCODE 3', 'title' => 'Steel Framing & Connections', 'desc' => 'Detailed RSJ sizing, bearing checks, splice plates, and site-ready fabrication notes.', 'img' => '1.jpg' ),
	array( 'tag' => 'EUROCODE 2 & 7', 'title' => 'Foundations & Slabs', 'desc' => 'Strip footings, padstones, retaining walls, and ground-bearing slab reinforcement schedules.', 'img' => '2.jpg' ),
	array( 'tag' => 'EUROCODE 5', 'title' => 'Timber & Loft Conversions', 'desc' => 'Floor joist trimming, dormer rafters, purlins, and structural stability calculations.', 'img' => '11.jpg' ),
);

$default_estimate_url = add_query_arg( 'scope', rawurlencode( $scopes[0]['title'] ), $pulse['estimate'] );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

	<div class="sdm-topbar">
		<div class="sdm-wrap sdm-topbar-inner">
			<span><?php echo esc_html( $brand['host'] ); ?> · <?php echo esc_html( $brand['vat_note'] ); ?></span>
			<span>
				<a href="<?php echo esc_url( $brand['whatsapp'] ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp: <?php echo esc_html( $brand['phone'] ); ?></a>
				·
				<a href="mailto:<?php echo esc_attr( $brand['email'] ); ?>"><?php echo esc_html( $brand['email'] ); ?></a>
			</span>
		</div>
	</div>

	<header class="sdm-header">
		<div class="sdm-wrap sdm-nav-inner">
			<a class="sdm-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="VPDL Logo">
				<?php endif; ?>
				<span class="sdm-brand-tag"><?php echo esc_html( $brand['code'] ); ?></span>
			</a>
			<div class="sdm-actions">
				<a class="sdm-btn sdm-btn-ghost" href="<?php echo esc_url( $pulse['expert'] ); ?>">Speak to Expert</a>
				<a class="sdm-btn sdm-btn-ghost" href="<?php echo esc_url( $pulse['contact'] ); ?>">Contact Us</a>
				<a class="sdm-btn sdm-btn-primary" id="sdmHeaderEstimateBtn" href="<?php echo esc_url( $default_estimate_url ); ?>">Estimate in 60s</a>
			</div>
		</div>
	</header>

	<main>
		<!-- Section 1: Dark Blueprint Hero -->
		<section class="sdm-hero">
			<div class="sdm-wrap sdm-hero-grid">
				<div>
					<span class="sdm-kicker">Structural Design &amp; Engineering · <?php echo esc_html( $brand['vat_note'] ); ?></span>
					<h1>Eurocode <span>structural calculations</span> built for site.</h1>
					<p class="sdm-lead">Steel beams, padstones, loft framing, foundations, and Building Control calculation packs — tracked and downloadable in your Pulse customer dashboard.</p>
					<div class="sdm-actions">
						<a class="sdm-btn sdm-btn-primary" href="<?php echo esc_url( $pulse['expert'] ); ?>">Speak to Expert</a>
						<a class="sdm-btn sdm-btn-blue" id="sdmHeroEstimateBtn" href="<?php echo esc_url( $default_estimate_url ); ?>">Estimate in 60s</a>
						<a class="sdm-btn sdm-btn-outline-light" href="<?php echo esc_url( $pulse['dashboard'] ); ?>">Go to Dashboard</a>
					</div>
				</div>
				<div class="sdm-spec-panel">
					<img src="<?php echo esc_url( $img_base . '22.jpg' ); ?>" alt="Structural Engineering Project">
					<div class="sdm-spec-list">
						<div class="sdm-spec-row"><span>Design Standards</span><strong>BS EN 1990 – 1997 (Eurocodes)</strong></div>
						<div class="sdm-spec-row"><span>Typical Issue</span><strong>5–7 Working Days</strong></div>
						<div class="sdm-spec-row"><span>VAT Policy</span><strong><?php echo esc_html( $brand['vat_note'] ); ?></strong></div>
						<div class="sdm-spec-row"><span>Customer Portal</span><strong>Pulse PDF Download</strong></div>
					</div>
				</div>
			</div>
		</section>

		<!-- Section 2: Engineering Scope & Calculation Packs -->
		<section class="sdm-section">
			<div class="sdm-wrap">
				<div class="sdm-section-head">
					<h2>Select Your Structural Scope</h2>
					<p>Choose a calculation category below to open your 60-second estimate inside Pulse.</p>
				</div>

				<div class="sdm-scope-bar" role="group" aria-label="Structural scope selector">
					<?php foreach ( $scopes as $idx => $scope ) : ?>
						<button
							type="button"
							class="sdm-scope-btn <?php echo 0 === $idx ? 'is-active' : ''; ?>"
							data-estimate-url="<?php echo esc_url( add_query_arg( 'scope', rawurlencode( $scope['title'] ), $pulse['estimate'] ) ); ?>"
						>
							<strong><?php echo esc_html( $scope['title'] ); ?></strong>
							<small><?php echo esc_html( $scope['sub'] ); ?></small>
						</button>
					<?php endforeach; ?>
				</div>

				<div class="sdm-pack-grid">
					<?php foreach ( $packages as $pack ) : ?>
						<article class="sdm-pack-card">
							<img src="<?php echo esc_url( $img_base . $pack['img'] ); ?>" alt="<?php echo esc_attr( $pack['title'] ); ?>">
							<div class="sdm-pack-body">
								<small><?php echo esc_html( $pack['tag'] ); ?></small>
								<h3><?php echo esc_html( $pack['title'] ); ?></h3>
								<p><?php echo esc_html( $pack['desc'] ); ?></p>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<!-- Section 3: Pulse Customer Dashboard Band -->
		<section class="sdm-cta-section">
			<div class="sdm-wrap">
				<div class="sdm-cta-band">
					<div>
						<span class="sdm-kicker">Pulse Customer Access</span>
						<h2>Read &amp; download your structural estimate.</h2>
						<p>Log in to Pulse to view calculation packs and quotes, or contact <?php echo esc_html( $brand['email'] ); ?> / WhatsApp <?php echo esc_html( $brand['phone'] ); ?>.</p>
					</div>
					<div class="sdm-actions">
						<a class="sdm-btn sdm-btn-primary" href="<?php echo esc_url( $pulse['dashboard'] ); ?>">Go to Dashboard ↗</a>
						<a class="sdm-btn sdm-btn-outline-light" href="<?php echo esc_url( $brand['whatsapp'] ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp Desk</a>
					</div>
				</div>
			</div>
		</section>
	</main>

	<footer class="sdm-footer">
		<div class="sdm-wrap sdm-topbar-inner">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> VPDL · <?php echo esc_html( $brand['host'] ); ?> · Registered in England · <?php echo esc_html( $brand['vat_note'] ); ?></span>
			<span class="sdm-footer-links">
				<a href="<?php echo esc_url( $brand['main_site'] ); ?>">Main Site</a>
				·
				<a href="<?php echo esc_url( $pulse['dashboard'] ); ?>">Go to Dashboard</a>
				·
				<a href="mailto:<?php echo esc_attr( $brand['email'] ); ?>"><?php echo esc_html( $brand['email'] ); ?></a>
			</span>
		</div>
	</footer>

	<script>
	(function() {
		var btns = document.querySelectorAll('.sdm-scope-btn');
		var hBtn = document.getElementById('sdmHeaderEstimateBtn');
		var heroBtn = document.getElementById('sdmHeroEstimateBtn');

		function updateEstimateUrls(url) {
			if (!url) return;
			if (hBtn) hBtn.setAttribute('href', url);
			if (heroBtn) heroBtn.setAttribute('href', url);
		}

		var activeBtn = document.querySelector('.sdm-scope-btn.is-active');
		if (activeBtn) {
			updateEstimateUrls(activeBtn.getAttribute('data-estimate-url'));
		}

		btns.forEach(function(btn) {
			btn.addEventListener('click', function() {
				btns.forEach(function(b) { b.classList.remove('is-active'); });
				btn.classList.add('is-active');
				updateEstimateUrls(btn.getAttribute('data-estimate-url'));
			});
		});
	})();
	</script>

<?php wp_footer(); ?>
</body>
</html>
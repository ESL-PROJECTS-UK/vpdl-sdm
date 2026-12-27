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

$top_banner_text = 'Serving Homeowners, Landlords & Developers All Over the UK';

$scopes = array(
	array( 'title' => 'Steel Beam & Padstone', 'sub' => 'Load-bearing wall removals' ),
	array( 'title' => 'Loft Structural Steel', 'sub' => 'Cranked ridge & floor joists' ),
	array( 'title' => 'Foundation & Raft', 'sub' => 'Trench fill & piled ground' ),
	array( 'title' => 'Building Control Pack', 'sub' => 'Full Eurocode calculations' ),
);

$packages = array(
	array( 'tag' => 'EUROCODE 3', 'title' => 'Steel Framing & Connections', 'desc' => 'Clear RSJ sizing, bearing checks, splice plates, and practical notes for your builder.', 'img' => '1.jpg' ),
	array( 'tag' => 'EUROCODE 2 & 7', 'title' => 'Foundations & Slabs', 'desc' => 'Strip footings, padstones, retaining walls, and slab reinforcement details.', 'img' => '2.jpg' ),
	array( 'tag' => 'EUROCODE 5', 'title' => 'Timber & Loft Conversions', 'desc' => 'Floor joist trimming, dormer rafters, purlins, and structural stability checks.', 'img' => '11.jpg' ),
);

$default_estimate_url = add_query_arg( 'scope', rawurlencode( $scopes[0]['title'] ), $pulse['estimate'] );
$whatsapp_expert_url  = add_query_arg( 'text', rawurlencode( 'Hi VPDL, I would like to speak to an expert about structural design and calculations.' ), $brand['whatsapp'] );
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
			<span><?php echo esc_html( $top_banner_text ); ?></span>
			<span>
				<a href="<?php echo esc_url( $whatsapp_expert_url ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp: <?php echo esc_html( $brand['phone'] ); ?></a>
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
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="VPDL Structural Design Logo">
				<?php endif; ?>
				<span class="sdm-brand-tag"><?php echo esc_html( $brand['code'] ); ?></span>
			</a>
			<div class="sdm-actions">
				<a class="sdm-btn sdm-btn-ghost" href="<?php echo esc_url( $whatsapp_expert_url ); ?>" target="_blank" rel="noopener noreferrer">Speak to an Expert</a>
				<a class="sdm-btn sdm-btn-ghost" href="<?php echo esc_url( $pulse['contact'] ); ?>">Contact Us</a>
				<a class="sdm-btn sdm-btn-primary" id="sdmHeaderEstimateBtn" href="<?php echo esc_url( $default_estimate_url ); ?>">Create Your Budget Estimate</a>
			</div>
		</div>
	</header>

	<main>
		<!-- Section 1: Dark Blueprint Hero -->
		<section class="sdm-hero">
			<div class="sdm-wrap sdm-hero-grid">
				<div>
					<span class="sdm-kicker">Structural Design &amp; Engineering · All Over the UK</span>
					<h1>Clear <span>structural calculations</span> ready for site.</h1>
					<p class="sdm-lead">Steel beams, padstones, loft framing, foundations, and Building Control calculation packs, all easy to track and download in your Pulse account.</p>
					<div class="sdm-actions">
						<a class="sdm-btn sdm-btn-primary" href="<?php echo esc_url( $whatsapp_expert_url ); ?>" target="_blank" rel="noopener noreferrer">Speak to an Expert</a>
						<a class="sdm-btn sdm-btn-blue" id="sdmHeroEstimateBtn" href="<?php echo esc_url( $default_estimate_url ); ?>">Create Your Budget Estimate</a>
						<a class="sdm-btn sdm-btn-outline-light" href="<?php echo esc_url( $pulse['dashboard'] ); ?>">Create Your Project Concept Designs</a>
					</div>
				</div>
				<div class="sdm-spec-panel">
					<img src="<?php echo esc_url( $img_base . '22.jpg' ); ?>" alt="VPDL UK Structural Engineering and Eurocode Calculation Project">
					<div class="sdm-spec-list">
						<div class="sdm-spec-row"><span>Design Standards</span><strong>BS EN 1990 – 1997 (Eurocodes)</strong></div>
						<div class="sdm-spec-row"><span>Typical Turnaround</span><strong>5–7 Working Days</strong></div>
						<div class="sdm-spec-row"><span>Coverage</span><strong>All Over the UK</strong></div>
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
					<p>Choose the calculation type you need below to create your budget estimate inside Pulse.</p>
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
							<img src="<?php echo esc_url( $img_base . $pack['img'] ); ?>" alt="<?php echo esc_attr( $pack['title'] . ' — ' . $pack['tag'] . ' UK Structural Calculations' ); ?>">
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
						<span class="sdm-kicker">Start Your Project</span>
						<h2>View &amp; download your structural estimate.</h2>
						<p>Get started online below, or reach our team at <?php echo esc_html( $brand['email'] ); ?> and WhatsApp <?php echo esc_html( $brand['phone'] ); ?>.</p>
					</div>
					<div class="sdm-actions">
						<a class="sdm-btn sdm-btn-primary" href="<?php echo esc_url( $pulse['dashboard'] ); ?>">Create Your Project Concept Designs ↗</a>
						<a class="sdm-btn sdm-btn-outline-light" href="<?php echo esc_url( $whatsapp_expert_url ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp Desk</a>
					</div>
				</div>
			</div>
		</section>
	</main>

	<footer class="sdm-footer">
		<div class="sdm-wrap sdm-topbar-inner">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> VPDL · <?php echo esc_html( $brand['host'] ); ?> · Registered in England · All Over the UK</span>
			<span class="sdm-footer-links">
				<a href="<?php echo esc_url( $default_estimate_url ); ?>">Create Your Budget Estimate</a>
				·
				<a href="<?php echo esc_url( $pulse['dashboard'] ); ?>">Create Your Project Concept Designs</a>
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
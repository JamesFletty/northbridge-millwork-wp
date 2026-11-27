<?php
/**
 * Front page.
 *
 * Editorial copy is filterable through theme mods so the studio can tune it
 * without touching code; projects come from the nb_project post type via the
 * same renderer the northbridge/project-grid block uses.
 *
 * @package Northbridge
 */

defined( 'ABSPATH' ) || exit;

get_header();

$northbridge_founded = (int) get_theme_mod( 'northbridge_founded', 1998 );

$northbridge_capabilities = array(
	array( __( 'Shop drawings & submittals', 'northbridge' ), __( 'Fully dimensioned drawings in Revit and AutoCAD, field-verified and coordinated with MEP before a single sheet of veneer is cut.', 'northbridge' ), __( 'Revit · AutoCAD · Field measure', 'northbridge' ) ),
	array( __( 'Engineering & mock-ups', 'northbridge' ), __( 'Joinery, substrate and hardware decided early, with full-size mock-ups of critical details for finish and fit approval.', 'northbridge' ), __( 'Prototypes · Hardware schedules · Samples', 'northbridge' ) ),
	array( __( 'CNC & precision fabrication', 'northbridge' ), __( 'Five-axis routing, veneer layup and edgebanding on a climate-controlled floor, sequence-matched panel to panel.', 'northbridge' ), __( '5-axis CNC · Vacuum press · Sequence matching', 'northbridge' ) ),
	array( __( 'Hand finishing', 'northbridge' ), __( 'Oils, catalyzed lacquers and custom stains matched to the approved sample under daylight-balanced light.', 'northbridge' ), __( 'Spray booth · Colour matching · Low-VOC', 'northbridge' ) ),
	array( __( 'Stone, metal & glass integration', 'northbridge' ), __( 'We coordinate stone, steel and glazing partners so a desk arrives as one assembly, not four trades on site.', 'northbridge' ), __( 'Single point of responsibility', 'northbridge' ) ),
	array( __( 'Installation', 'northbridge' ), __( 'Our own crews install, protect and punch-list, led by the same project manager who ran your drawings.', 'northbridge' ), __( 'In-house crews · Union-compatible', 'northbridge' ) ),
);

$northbridge_process = array(
	array( __( 'Drawings', 'northbridge' ), __( 'Weeks 1–3', 'northbridge' ), __( 'Field measure, shop drawings, submittals and finish samples. Nothing is cut until you sign.', 'northbridge' ) ),
	array( __( 'Engineering', 'northbridge' ), __( 'Weeks 3–5', 'northbridge' ), __( 'Cut lists, CNC programming, hardware procurement and a mock-up of every critical joint.', 'northbridge' ) ),
	array( __( 'Fabrication', 'northbridge' ), __( 'Weeks 5–12', 'northbridge' ), __( 'Machining, veneering, assembly and finishing, photographed weekly for your project file.', 'northbridge' ) ),
	array( __( 'Installation', 'northbridge' ), __( 'Weeks 12–16', 'northbridge' ), __( 'Delivered in install sequence, set by our crews, punch-listed with your superintendent.', 'northbridge' ) ),
);
?>

<section class="nb-hero nb-wrap" aria-labelledby="nb-hero-title">
	<div class="nb-grid">
		<p class="nb-index nb-hero__index"><span>(01)</span> <?php esc_html_e( 'Studio', 'northbridge' ); ?></p>
		<h1 id="nb-hero-title" class="nb-hero__title">
			<?php
			echo wp_kses(
				get_theme_mod( 'northbridge_hero_title', __( 'Millwork, <em>drawn,</em> engineered and built under one roof.', 'northbridge' ) ),
				array( 'em' => array() )
			);
			?>
		</h1>
	</div>

	<div class="nb-grid nb-hero__sub">
		<p class="nb-hero__lead">
			<?php echo esc_html( get_theme_mod( 'northbridge_hero_lead', __( 'Northbridge is a fabrication studio for architects, interior designers and general contractors. We turn design intent into shop drawings, CNC-cut parts and hand-finished casework, then install it ourselves: hotel bars, law-firm receptions, reading rooms and homes.', 'northbridge' ) ) ); ?>
		</p>
		<dl class="nb-specs nb-hero__specs">
			<div><dt><?php esc_html_e( 'Founded', 'northbridge' ); ?></dt><dd><?php echo esc_html( (string) $northbridge_founded ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Shop floor', 'northbridge' ); ?></dt><dd><?php esc_html_e( '42,000 sq ft, Lowell MA', 'northbridge' ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Standard', 'northbridge' ); ?></dt><dd><?php esc_html_e( 'AWI Premium Grade', 'northbridge' ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Typical lead', 'northbridge' ); ?></dt><dd><?php esc_html_e( '10–16 weeks', 'northbridge' ); ?></dd></div>
		</dl>
	</div>

	<figure class="nb-hero__figure">
		<?php get_template_part( 'template-parts/drawing-reception' ); ?>
		<figcaption class="nb-hero__caption">
			<span class="nb-index"><?php esc_html_e( 'Fig. 01', 'northbridge' ); ?></span>
			<span><?php esc_html_e( 'Reception desk, Hale & Morrow LLP, Boston. Front elevation, 1:20.', 'northbridge' ); ?></span>
			<span><?php esc_html_e( 'Sheet A5.0 — issued for fabrication', 'northbridge' ); ?></span>
		</figcaption>
	</figure>
</section>

<section class="nb-stats" aria-label="<?php esc_attr_e( 'Studio in numbers', 'northbridge' ); ?>">
	<div class="nb-wrap nb-stats__grid">
		<div class="nb-stat" data-nb-reveal><span class="nb-stat__n"><?php echo esc_html( (string) ( (int) wp_date( 'Y' ) - $northbridge_founded ) ); ?></span><span class="nb-stat__l"><?php esc_html_e( 'Years on the shop floor', 'northbridge' ); ?></span></div>
		<div class="nb-stat" data-nb-reveal><span class="nb-stat__n">1,140</span><span class="nb-stat__l"><?php esc_html_e( 'Commissions delivered', 'northbridge' ); ?></span></div>
		<div class="nb-stat" data-nb-reveal><span class="nb-stat__n">31</span><span class="nb-stat__l"><?php esc_html_e( 'Craftspeople & engineers', 'northbridge' ); ?></span></div>
		<div class="nb-stat" data-nb-reveal><span class="nb-stat__n">97<small>%</small></span><span class="nb-stat__l"><?php esc_html_e( 'Installs on or ahead of schedule', 'northbridge' ); ?></span></div>
	</div>
</section>

<section class="nb-section nb-wrap" id="work" aria-labelledby="nb-work-title">
	<header class="nb-grid nb-section__head">
		<p class="nb-index"><span>(02)</span> <?php esc_html_e( 'Selected work', 'northbridge' ); ?></p>
		<div class="nb-section__heading">
			<h2 id="nb-work-title" class="nb-section__title"><?php esc_html_e( 'Recent commissions', 'northbridge' ); ?></h2>
			<p class="nb-section__intro"><?php esc_html_e( 'Hospitality, workplace, civic and residential interiors across New England, 2022–2025.', 'northbridge' ); ?></p>
		</div>
		<a class="nb-link-arrow nb-section__more" href="<?php echo esc_url( get_post_type_archive_link( 'nb_project' ) ); ?>"><?php esc_html_e( 'Index of all work', 'northbridge' ); ?></a>
	</header>
	<?php
	echo northbridge_render_project_grid( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in renderer.
		array(
			'count'      => 6,
			'showFilter' => true,
		)
	);
	?>
</section>

<section class="nb-section nb-wrap nb-capabilities" id="capabilities" aria-labelledby="nb-cap-title">
	<div class="nb-grid">
		<div class="nb-capabilities__aside">
			<p class="nb-index"><span>(03)</span> <?php esc_html_e( 'Capabilities', 'northbridge' ); ?></p>
			<h2 id="nb-cap-title" class="nb-section__title"><?php esc_html_e( 'One shop, every phase.', 'northbridge' ); ?></h2>
			<p class="nb-section__intro"><?php esc_html_e( 'Architects send us a design. We send back drawings their contractor can build from, and then we build it. One contract, one schedule, one person to call.', 'northbridge' ); ?></p>
		</div>
		<ol class="nb-capabilities__list">
			<?php foreach ( $northbridge_capabilities as $northbridge_i => [ $northbridge_title, $northbridge_text, $northbridge_tags ] ) : ?>
				<li class="nb-capability" data-nb-reveal>
					<span class="nb-capability__no"><?php echo esc_html( sprintf( '%02d', $northbridge_i + 1 ) ); ?></span>
					<h3 class="nb-capability__title"><?php echo esc_html( $northbridge_title ); ?></h3>
					<p class="nb-capability__text"><?php echo esc_html( $northbridge_text ); ?></p>
					<p class="nb-capability__tags"><?php echo esc_html( $northbridge_tags ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<section class="nb-process" id="process" aria-labelledby="nb-process-title">
	<div class="nb-wrap">
		<header class="nb-grid nb-section__head">
			<p class="nb-index"><span>(04)</span> <?php esc_html_e( 'Process', 'northbridge' ); ?></p>
			<h2 id="nb-process-title" class="nb-section__title nb-process__title"><?php esc_html_e( 'How a commission moves through the shop.', 'northbridge' ); ?></h2>
		</header>
		<ol class="nb-process__steps">
			<?php foreach ( $northbridge_process as $northbridge_i => [ $northbridge_title, $northbridge_when, $northbridge_text ] ) : ?>
				<li class="nb-step" data-nb-reveal>
					<span class="nb-step__no"><?php echo esc_html( (string) ( $northbridge_i + 1 ) ); ?></span>
					<p class="nb-step__when"><?php echo esc_html( $northbridge_when ); ?></p>
					<h3 class="nb-step__title"><?php echo esc_html( $northbridge_title ); ?></h3>
					<p class="nb-step__text"><?php echo esc_html( $northbridge_text ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<section class="nb-section nb-wrap nb-quote" id="studio" aria-label="<?php esc_attr_e( 'Client testimonial', 'northbridge' ); ?>">
	<div class="nb-grid">
		<p class="nb-index"><span>(05)</span> <?php esc_html_e( 'In practice', 'northbridge' ); ?></p>
		<figure class="nb-quote__figure" data-nb-reveal>
			<blockquote>
				<p><?php esc_html_e( 'Their shop drawings caught a structural conflict our own set missed. The reception desk went in a week early, and every flute lands on the ceiling grid.', 'northbridge' ); ?></p>
			</blockquote>
			<figcaption><span><?php esc_html_e( 'Dana Whitcombe, AIA', 'northbridge' ); ?></span><span><?php esc_html_e( 'Principal, Pell Whitcombe Architects', 'northbridge' ); ?></span></figcaption>
		</figure>
	</div>
</section>

<section class="nb-contact" id="contact" aria-labelledby="nb-contact-title">
	<div class="nb-wrap nb-grid">
		<div class="nb-contact__lead">
			<p class="nb-index"><span>(06)</span> <?php esc_html_e( 'Contact', 'northbridge' ); ?></p>
			<h2 id="nb-contact-title" class="nb-contact__title"><?php esc_html_e( 'Have drawings? Send them over.', 'northbridge' ); ?></h2>
			<p class="nb-section__intro"><?php esc_html_e( 'Bid packages, design-assist questions and shop visits. Every bid request gets a reply within two business days.', 'northbridge' ); ?></p>
		</div>
		<dl class="nb-specs nb-contact__specs">
			<div><dt><?php esc_html_e( 'Estimating', 'northbridge' ); ?></dt><dd><a href="mailto:bids@northbridge.example">bids@northbridge.example</a></dd></div>
			<div><dt><?php esc_html_e( 'Telephone', 'northbridge' ); ?></dt><dd><a href="tel:+19785550142">(978) 555-0142</a></dd></div>
			<div><dt><?php esc_html_e( 'Shop', 'northbridge' ); ?></dt><dd><?php esc_html_e( '1 Northbridge Yard, Lowell, MA 01852', 'northbridge' ); ?></dd></div>
			<div><dt><?php esc_html_e( 'Accepts', 'northbridge' ); ?></dt><dd><?php esc_html_e( 'PDF, DWG, RVT, IFC', 'northbridge' ); ?></dd></div>
		</dl>
		<a class="nb-button nb-button--solid nb-contact__cta" href="mailto:bids@northbridge.example?subject=Bid%20package"><?php esc_html_e( 'Start a bid package', 'northbridge' ); ?></a>
	</div>
</section>

<?php
get_footer();

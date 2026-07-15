<?php
/**
 * Template Name: Investor Relations
 * Description: IR area — thesis, trajectory, and password-protected fact-sheet download.
 *
 * @package alphatec
 */
get_header();

$factsheet_configured = ( '' !== alphatec_ir_factsheet_url() );
$ir_error   = isset( $_GET['ir_error'] ) ? sanitize_key( wp_unslash( $_GET['ir_error'] ) ) : '';
$ir_errors  = array(
	'email'   => __( 'Please enter a valid email address.', 'alphatec' ),
	'consent' => __( 'Please tick the consent box to receive the fact sheet.', 'alphatec' ),
	'nonce'   => __( 'Your session expired. Please try again.', 'alphatec' ),
	'unset'   => __( 'The fact sheet is not available yet. Please contact Investor Relations.', 'alphatec' ),
);
$ir_error_msg  = isset( $ir_errors[ $ir_error ] ) ? $ir_errors[ $ir_error ] : '';
$datenschutz   = get_permalink( get_page_by_path( 'datenschutz' ) );
?>

<!-- HERO -->
<header class="page-hero">
	<div class="wrap">
		<p class="eyebrow">Investor Relations</p>
		<h1>Platform. Intelligence. Growth.</h1>
		<p class="lead">ALPHA Compliance Hub generates scalable recurring revenues through compliance automation. ALPHATEC AI Services expands customer value through high-impact AI solutions, digital transformation and enterprise intelligence. Together, they create a unique ecosystem where compliance data becomes a strategic asset.</p>
	</div>
</header>

<!-- THESIS -->
<section style="padding-top:48px">
	<div class="wrap">
		<div class="split">
			<div class="reveal">
				<h2 style="margin-bottom:18px">Invest in the Future of Compliance Intelligence.</h2>
				<p style="margin-bottom:14px">Regulatory complexity is increasing. Manual processes do not scale. Artificial intelligence changes the economics of compliance.</p>
				<p style="margin-bottom:14px">ALPHATEC combines AI, regulatory expertise and software to build the next generation of Technical &amp; Regulatory Compliance infrastructure. Through ALPHA Compliance Hub and ALPHATEC AI Services, we are transforming compliance from a cost center into a strategic intelligence layer.</p>
				<div class="inv" style="grid-template-columns:1fr; margin-top:24px">
					<div class="left" style="padding:28px">
						<div class="kws" style="margin-top:0">
							<span>AI-driven Compliance Platform</span>
							<span>Recurring Scalable Revenue</span>
							<span>Enterprise AI Solutions</span>
							<span>Regulatory Intelligence</span>
							<span>High-Value Industry Focus</span>
							<span>Global Market Potential</span>
						</div>
					</div>
				</div>
			</div>

			<!-- FACT SHEET DOWNLOAD -->
			<div class="reveal">
				<div class="inv" style="grid-template-columns:1fr">
					<div class="right" style="padding:36px; border-left:0">
						<div class="lock">&#128274; Confidential &middot; Email required</div>
						<h3 style="margin-bottom:10px; font-size:1.4rem">Investor Fact Sheet</h3>
						<p style="font-size:0.94rem; margin-bottom:8px">Confidential &mdash; for investor discussion (current: Q2 2026). Enter your email to receive the fact sheet.</p>

						<?php if ( $factsheet_configured ) : ?>
							<form class="ir-form" method="post" action="<?php echo esc_url( add_query_arg( 'ir_download', '1', get_permalink() ) ); ?>">
								<?php wp_nonce_field( 'alphatec_ir', 'ir_nonce' ); ?>
								<label class="screen-reader-text" for="ir_email">Your email address</label>
								<input type="email" id="ir_email" name="ir_email" placeholder="you@company.com" required autocomplete="email" value="<?php echo isset( $_POST['ir_email'] ) ? esc_attr( sanitize_email( wp_unslash( $_POST['ir_email'] ) ) ) : ''; ?>">

								<!-- Honeypot: hidden from humans, tempting to bots. -->
								<div class="ir-hp" aria-hidden="true">
									<label for="ir_company">Company (leave blank)</label>
									<input type="text" id="ir_company" name="ir_company" tabindex="-1" autocomplete="off">
								</div>

								<label class="ir-consent">
									<input type="checkbox" name="ir_consent" value="1" required>
									<span>I agree that ALPHATEC may contact me about this fact sheet and store my email for that purpose, as described in the <a href="<?php echo esc_url( $datenschutz ); ?>" target="_blank" rel="noopener">privacy policy</a>.</span>
								</label>

								<button class="btn primary block" type="submit">Send me the Fact Sheet <span class="arr" aria-hidden="true">&rarr;</span></button>
								<?php if ( $ir_error_msg ) : ?>
									<span class="ir-error"><?php echo esc_html( $ir_error_msg ); ?></span>
								<?php endif; ?>
							</form>
							<p style="font-size:0.8rem; color:var(--ink-2); margin-top:10px">We&rsquo;ll email you the fact sheet and may follow up. No newsletter, unsubscribe anytime.</p>
						<?php else : ?>
							<div class="review-note" style="border-color:var(--warn); margin-top:14px">
								<b>Setup required:</b> add the fact-sheet PDF URL in
								<em>Appearance &rarr; Customize &rarr; Investor Relations</em> (or via <code>ALPHATEC_IR_FACTSHEET_URL</code> in wp-config.php). The download form appears here once it is set.
							</div>
						<?php endif; ?>

						<p style="font-size:0.86rem; margin-top:22px">Request access from our Investor Relations Team<br><a href="mailto:investor.relations@alpha-tec.gmbh" style="color:var(--red)">investor.relations@alpha-tec.gmbh</a></p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- TRAJECTORY -->
<section class="band">
	<div class="wrap">
		<div class="sec-head reveal">
			<p class="eyebrow">Financial Performance &amp; Scaling Trajectory</p>
			<h2>Post-turnaround acceleration and operating leverage.</h2>
			<p>Illustrative figures from the current investor fact sheet. AI-based process automation reduces marginal delivery costs; TecReg module reuse and low capital intensity drive margin expansion.</p>
		</div>
		<div class="table-scroll reveal">
			<table class="metric-table">
				<thead>
					<tr><th>FY</th><th>Revenue (&euro;)</th><th>EBITDA (&euro;)</th><th>EBITDA Margin</th></tr>
				</thead>
				<tbody>
					<tr><td>2025</td><td>15,300</td><td>6,120</td><td>40%</td></tr>
					<tr><td>2026</td><td>350,000</td><td>35,000</td><td>10%</td></tr>
					<tr><td>2027</td><td>5,500,000</td><td>1,100,000</td><td>20%</td></tr>
					<tr><td>2028</td><td>10,500,000</td><td>2,625,000</td><td>25%</td></tr>
					<tr><td>2029</td><td>19,800,000</td><td>5,940,000</td><td>30%</td></tr>
				</tbody>
			</table>
		</div>
		<div class="review-note reveal" style="max-width:74ch; margin-top:20px">
			<b>Please review before publishing:</b> these are confidential, forward-looking projections from the fact sheet. Confirm whether they should appear publicly on the website or remain inside the gated PDF only.
		</div>
	</div>
</section>

<!-- VISION -->
<section>
	<div class="wrap">
		<div class="sec-head reveal">
			<p class="eyebrow">The Opportunity</p>
			<h2>Building the Operating System for Regulated Industries.</h2>
			<p>We believe the future of compliance is automated, predictive and data-driven. ALPHA Compliance Hub creates the digital foundation; ALPHATEC AI Services unlocks intelligence from data. Together, they form a scalable platform for manufacturers, infrastructure operators and regulated organizations worldwide.</p>
		</div>
		<div class="inv reveal">
			<div class="left">
				<h3 style="font-size:1.5rem; margin-bottom:12px">Interested in becoming part of the next generation of RegTech and Industrial AI?</h3>
				<p>Explore strategic partnerships, investment opportunities and the future of AI-powered compliance intelligence.</p>
			</div>
			<div class="right">
				<h3 style="margin-bottom:10px">Contact Investor Relations</h3>
				<p style="font-size:0.94rem; margin-bottom:18px">Get in touch to discuss the platform, trajectory and strategic options.</p>
				<a class="btn primary block" href="mailto:investor.relations@alpha-tec.gmbh">Get in Touch <span class="arr" aria-hidden="true">&rarr;</span></a>
				<p style="font-size:0.86rem; margin-top:16px"><a href="mailto:investor.relations@alpha-tec.gmbh" style="color:var(--red)">investor.relations@alpha-tec.gmbh</a></p>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>

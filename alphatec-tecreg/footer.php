<?php
/**
 * Footer: legal links, mandatory funding logos, contact.
 *
 * @package alphatec
 */
?>
</main><!-- #main -->

<?php
$demo_ok      = isset( $_GET['demo_ok'] );
$demo_err     = isset( $_GET['demo_error'] ) ? sanitize_key( wp_unslash( $_GET['demo_error'] ) ) : '';
$demo_errs    = array(
	'email'   => __( 'Please enter a valid work email.', 'alphatec' ),
	'consent' => __( 'Please tick the consent box so we can contact you.', 'alphatec' ),
	'nonce'   => __( 'Your session expired. Please try again.', 'alphatec' ),
);
$demo_err_msg = isset( $demo_errs[ $demo_err ] ) ? $demo_errs[ $demo_err ] : '';
$demo_dz      = get_permalink( get_page_by_path( 'datenschutz' ) );
?>
<div id="demo" class="modal demo-modal" role="dialog" aria-modal="true" aria-labelledby="demo-title" aria-hidden="true">
	<a href="#" class="modal__backdrop" tabindex="-1" aria-hidden="true"></a>
	<div class="modal__dialog" role="document">
		<a href="#" class="modal__close" aria-label="Close">&times;</a>
		<div class="demo-grid">
			<div class="demo-intro">
				<p class="eyebrow">Request a Demo</p>
				<h2 id="demo-title">See ALPHA Compliance Hub in action.</h2>
				<p>Leave your details and our team will set up a personalized walkthrough &mdash; tailored to your products, certifications and target markets.</p>
				<ul class="demo-points">
					<li>30-minute tailored walkthrough</li>
					<li>Answers on certification, market access &amp; AI automation</li>
					<li>No obligation</li>
				</ul>
			</div>

			<div class="demo-formwrap">
				<?php if ( $demo_ok ) : ?>
					<div class="demo-success" role="status">
						<div class="demo-success__mark" aria-hidden="true">&#10003;</div>
						<h3>Thank you &mdash; request received.</h3>
						<p>Our team will be in touch shortly at the email you provided.</p>
					</div>
				<?php else : ?>
					<form class="demo-form" method="post" action="#demo">
						<?php wp_nonce_field( 'alphatec_demo', 'demo_nonce' ); ?>
						<div class="demo-row">
							<label class="field">
								<span>Name</span>
								<input type="text" name="demo_name" autocomplete="name" placeholder="Jane Doe">
							</label>
							<label class="field">
								<span>Company</span>
								<input type="text" name="demo_company" autocomplete="organization" placeholder="Acme GmbH">
							</label>
						</div>
						<label class="field">
							<span>Work email <em>*</em></span>
							<input type="email" name="demo_email" required autocomplete="email" placeholder="jane@company.com" value="<?php echo isset( $_POST['demo_email'] ) ? esc_attr( sanitize_email( wp_unslash( $_POST['demo_email'] ) ) ) : ''; ?>">
						</label>

						<!-- Honeypot: hidden from humans. -->
						<div class="demo-hp" aria-hidden="true">
							<label>Website <input type="text" name="demo_website" tabindex="-1" autocomplete="off"></label>
						</div>

						<label class="demo-consent">
							<input type="checkbox" name="demo_consent" value="1" required>
							<span>I agree to be contacted about my request and accept the <a href="<?php echo esc_url( $demo_dz ); ?>" target="_blank" rel="noopener">privacy policy</a>.</span>
						</label>

						<?php if ( $demo_err_msg ) : ?>
							<p class="demo-error"><?php echo esc_html( $demo_err_msg ); ?></p>
						<?php endif; ?>

						<button class="btn primary block" type="submit">Send request <span class="arr" aria-hidden="true">&rarr;</span></button>
					</form>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>

<?php
$session_ok      = isset( $_GET['session_ok'] );
$session_err     = isset( $_GET['session_error'] ) ? sanitize_key( wp_unslash( $_GET['session_error'] ) ) : '';
$session_err_msg = isset( $demo_errs[ $session_err ] ) ? $demo_errs[ $session_err ] : '';
?>
<div id="session" class="modal demo-modal" role="dialog" aria-modal="true" aria-labelledby="session-title" aria-hidden="true">
	<a href="#" class="modal__backdrop" tabindex="-1" aria-hidden="true"></a>
	<div class="modal__dialog" role="document">
		<a href="#" class="modal__close" aria-label="Close">&times;</a>
		<div class="demo-grid">
			<div class="demo-intro">
				<p class="eyebrow">Book a Working Session</p>
				<h2 id="session-title">Tell us what you want to build.</h2>
				<p>Share your problem statement and our team will set up a working session to scope it.</p>
				<ul class="demo-points">
					<li>Focused problem-solving conversation</li>
					<li>A practical path from problem to working solution</li>
					<li>No obligation</li>
				</ul>
			</div>

			<div class="demo-formwrap">
				<?php if ( $session_ok ) : ?>
					<div class="demo-success" role="status">
						<div class="demo-success__mark" aria-hidden="true">&#10003;</div>
						<h3>Thank you &mdash; request received.</h3>
						<p>Our team will be in touch shortly at the email you provided.</p>
					</div>
				<?php else : ?>
					<form class="demo-form" method="post" action="#session">
						<?php wp_nonce_field( 'alphatec_session', 'session_nonce' ); ?>
						<div class="demo-row">
							<label class="field">
								<span>Name</span>
								<input type="text" name="session_name" autocomplete="name" placeholder="Jane Doe">
							</label>
							<label class="field">
								<span>Company</span>
								<input type="text" name="session_company" autocomplete="organization" placeholder="Acme GmbH">
							</label>
						</div>
						<label class="field">
							<span>Work email <em>*</em></span>
							<input type="email" name="session_email" required autocomplete="email" placeholder="jane@company.com" value="<?php echo isset( $_POST['session_email'] ) ? esc_attr( sanitize_email( wp_unslash( $_POST['session_email'] ) ) ) : ''; ?>">
						</label>
						<label class="field">
							<span>What would you like us to build?</span>
							<textarea name="session_message" rows="4" placeholder="Briefly describe your problem statement &mdash; the challenge, the data or process involved, and what a good outcome looks like."><?php echo isset( $_POST['session_message'] ) ? esc_textarea( sanitize_textarea_field( wp_unslash( $_POST['session_message'] ) ) ) : ''; ?></textarea>
						</label>

						<!-- Honeypot: hidden from humans. -->
						<div class="demo-hp" aria-hidden="true">
							<label>Website <input type="text" name="session_website" tabindex="-1" autocomplete="off"></label>
						</div>

						<label class="demo-consent">
							<input type="checkbox" name="session_consent" value="1" required>
							<span>I agree to be contacted about my request and accept the <a href="<?php echo esc_url( $demo_dz ); ?>" target="_blank" rel="noopener">privacy policy</a>.</span>
						</label>

						<?php if ( $session_err_msg ) : ?>
							<p class="demo-error"><?php echo esc_html( $session_err_msg ); ?></p>
						<?php endif; ?>

						<button class="btn primary block" type="submit">Send request <span class="arr" aria-hidden="true">&rarr;</span></button>
					</form>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>

<?php
$sales_ok      = isset( $_GET['sales_ok'] );
$sales_err     = isset( $_GET['sales_error'] ) ? sanitize_key( wp_unslash( $_GET['sales_error'] ) ) : '';
$sales_err_msg = isset( $demo_errs[ $sales_err ] ) ? $demo_errs[ $sales_err ] : '';
?>
<div id="sales" class="modal demo-modal" role="dialog" aria-modal="true" aria-labelledby="sales-title" aria-hidden="true">
	<a href="#" class="modal__backdrop" tabindex="-1" aria-hidden="true"></a>
	<div class="modal__dialog" role="document">
		<a href="#" class="modal__close" aria-label="Close">&times;</a>
		<div class="demo-grid">
			<div class="demo-intro">
				<p class="eyebrow">Talk to Sales</p>
				<h2 id="sales-title">Let&rsquo;s find the right plan for you.</h2>
				<p>Leave your details and our team will walk you through platform access and enterprise options.</p>
				<ul class="demo-points">
					<li>Tailored to your organization&rsquo;s needs</li>
					<li>Pricing, packaging &amp; guidance</li>
					<li>No obligation</li>
				</ul>
			</div>

			<div class="demo-formwrap">
				<?php if ( $sales_ok ) : ?>
					<div class="demo-success" role="status">
						<div class="demo-success__mark" aria-hidden="true">&#10003;</div>
						<h3>Thank you &mdash; request received.</h3>
						<p>Our sales team will be in touch shortly at the email you provided.</p>
					</div>
				<?php else : ?>
					<form class="demo-form" method="post" action="#sales">
						<?php wp_nonce_field( 'alphatec_sales', 'sales_nonce' ); ?>
						<div class="demo-row">
							<label class="field">
								<span>Name</span>
								<input type="text" name="sales_name" autocomplete="name" placeholder="Jane Doe">
							</label>
							<label class="field">
								<span>Company</span>
								<input type="text" name="sales_company" autocomplete="organization" placeholder="Acme GmbH">
							</label>
						</div>
						<label class="field">
							<span>Work email <em>*</em></span>
							<input type="email" name="sales_email" required autocomplete="email" placeholder="jane@company.com" value="<?php echo isset( $_POST['sales_email'] ) ? esc_attr( sanitize_email( wp_unslash( $_POST['sales_email'] ) ) ) : ''; ?>">
						</label>

						<!-- Honeypot: hidden from humans. -->
						<div class="demo-hp" aria-hidden="true">
							<label>Website <input type="text" name="sales_website" tabindex="-1" autocomplete="off"></label>
						</div>

						<label class="demo-consent">
							<input type="checkbox" name="sales_consent" value="1" required>
							<span>I agree to be contacted about my request and accept the <a href="<?php echo esc_url( $demo_dz ); ?>" target="_blank" rel="noopener">privacy policy</a>.</span>
						</label>

						<?php if ( $sales_err_msg ) : ?>
							<p class="demo-error"><?php echo esc_html( $sales_err_msg ); ?></p>
						<?php endif; ?>

						<button class="btn primary block" type="submit">Send request <span class="arr" aria-hidden="true">&rarr;</span></button>
					</form>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>

<footer class="site-footer">
	<div class="wrap">
		<div class="foot-grid">
			<div class="foot-col foot-about">
				<?php $brand_uri = get_stylesheet_directory_uri() . '/assets/img/'; ?>
				<a class="brand brand--footer" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="ALPHATEC home">
					<img class="brand__logo brand__logo--light" src="<?php echo esc_url( $brand_uri . 'logo-alphatec.png' ); ?>" alt="" width="3100" height="375" loading="lazy" decoding="async">
					<img class="brand__logo brand__logo--dark" src="<?php echo esc_url( $brand_uri . 'logo-alphatec-dark.png' ); ?>" alt="" width="3100" height="375" loading="lazy" decoding="async">
				</a>
				<!-- <p class="foot-lead">Building the operating system for regulated industries &mdash; where compliance becomes automated, predictive and data-driven.</p> -->
				<address class="foot-contact">
					<span class="foot-contact__name">ALPHATEC GmbH</span>
					<span>Kassbergstra&szlig;e 39 &middot; 09112 Chemnitz, Germany</span>
					<span><a href="mailto:thomas.krause@alpha-tec.gmbh">thomas.krause@alpha-tec.gmbh</a></span>
					<span><a href="tel:+493716665840">+49 371 666 58 40</a></span>
				</address>
			</div>

			<div class="foot-col">
				<h4>Compliance Hub</h4>
				<a href="<?php echo esc_url( home_url( '/alpha-compliance-hub/' ) ); ?>">Platform Overview</a>
				<a href="<?php echo esc_url( home_url( '/alpha-compliance-hub/#product-list' ) ); ?>">Product List</a>
				<a href="<?php echo esc_url( home_url( '/alpha-compliance-hub/#certify' ) ); ?>">Certify</a>
				<a href="<?php echo esc_url( home_url( '/alpha-compliance-hub/#predictive' ) ); ?>">Predictive Management</a>
				<a href="<?php echo esc_url( '#demo' ); ?>">Request Demo</a>
			</div>

			<div class="foot-col">
				<h4>Company</h4>
				<a href="<?php echo esc_url( home_url( '/ai-services/' ) ); ?>">AI Services</a>
				<a href="<?php echo esc_url( home_url( '/investor-relations/' ) ); ?>">Investor Relations</a>
				<a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>">Pricing</a>
				<a href="mailto:investor.relations@alpha-tec.gmbh">Investor Contact</a>
			</div>

			<div class="foot-col">
				<h4>Legal</h4>
				<a href="<?php echo esc_url( home_url( '/impressum/' ) ); ?>">Impressum</a>
				<a href="<?php echo esc_url( home_url( '/datenschutz/' ) ); ?>">Datenschutz / Privacy Policy</a>
			</div>
		</div>

		<!-- MANDATORY FUNDING & GRANT ACKNOWLEDGEMENTS (official supplied assets). -->
		<div class="funding">
			<div class="note">Co-funded / supported by</div>
			<div class="logos">
				<img class="funding-logo wide"
					src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/efre-esf-eu-sachsen.png' ); ?>"
					alt="Kofinanziert von der Europ&auml;ischen Union &middot; Diese Ma&szlig;nahme wird mitfinanziert durch Steuermittel auf der Grundlage des vom S&auml;chsischen Landtag beschlossenen Haushaltes"
					width="2011" height="369" loading="lazy">
				<img class="funding-logo seal"
					src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/bsfz-siegel-2026.svg' ); ?>"
					alt="BSFZ FuE-Siegel 2026 &mdash; Bescheinigung Forschungszulage"
					width="1000" height="1000" loading="lazy">
			</div>
		</div>

		<div class="foot-base">
			<span>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> ALPHATEC GmbH. All rights reserved.</span>
			<span>Dr. Thomas Krause, CEO &middot; Prof. Dr. Julia Krause, CTO</span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

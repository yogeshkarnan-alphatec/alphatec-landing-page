<?php
/**
 * Template Name: ALPHATEC AI Services
 * Description: AI Services division — build compliance intelligence, what we build, data-to-prediction flow.
 *
 * @package alphatec
 */
get_header();
?>

<!-- HERO -->
<header class="page-hero">
	<div class="wrap">
		<p class="eyebrow">ALPHATEC AI Services &middot; Data. Intelligence. Action.</p>
		<h1>Ready to Build<br>Intelligence?</h1>
		<p class="lead">Turn data into decisions. Partner with ALPHATEC to create AI-powered systems that improve efficiency, increase transparency and accelerate business performance &mdash; for manufacturers, organizations and regulated industries.</p>
		<div class="hero-cta">
			<?php
			alphatec_btn( 'Book an AI Strategy Session', home_url( '/ai-services/#strategy' ), 'primary' );
			alphatec_btn( 'Explore What\'s Possible', home_url( '/ai-services/#build' ), 'ghost' );
			?>
		</div>
	</div>
</header>

<!-- DATA -> ACTION -->
<section class="band">
	<div class="wrap">
		<div class="split">
			<div class="reveal">
				<p class="eyebrow">Data. Intelligence. Action.</p>
				<h2 style="margin-bottom:16px">Most organizations are surrounded by data but lack visibility.</h2>
				<p style="margin-bottom:14px">ALPHATEC combines AI, automation, compliance expertise and enterprise integration to turn information into measurable business value.</p>
				<p>From technical documentation and compliance records to engineering data and operational knowledge, we create AI-driven solutions that accelerate decisions and reduce manual effort.</p>
			</div>
			<div class="diagram reveal" aria-hidden="true">
				<!-- Data -> Knowledge -> Intelligence -> Automation -> Prediction -->
				<svg viewBox="0 0 300 380" role="img" aria-label="Data refined into knowledge, intelligence, automation and prediction">
					<path class="flow-line animated" d="M150 44 V70"/>
					<path class="flow-line animated" d="M150 110 V136"/>
					<path class="flow-line animated" d="M150 176 V202"/>
					<path class="flow-line animated" d="M150 242 V268"/>
					<rect x="70" y="14" width="160" height="30" rx="8" class="node-box"/><text x="150" y="34" text-anchor="middle" class="node-label dim">Data</text>
					<rect x="70" y="80" width="160" height="30" rx="8" class="node-box"/><text x="150" y="100" text-anchor="middle" class="node-label dim">Knowledge</text>
					<rect x="70" y="146" width="160" height="30" rx="8" class="node-box" stroke="var(--cyan)"/><text x="150" y="166" text-anchor="middle" class="node-label">Intelligence</text>
					<rect x="70" y="212" width="160" height="30" rx="8" class="node-box"/><text x="150" y="232" text-anchor="middle" class="node-label dim">Automation</text>
					<rect x="70" y="278" width="160" height="30" rx="8" class="node-box" stroke="var(--red)"/><text x="150" y="298" text-anchor="middle" class="node-label" style="fill:var(--red)">Prediction</text>
				</svg>
			</div>
		</div>
	</div>
</section>

<!-- BUILD COMPLIANCE INTELLIGENCE -->
<section id="build">
	<div class="wrap">
		<div class="split">
			<div class="reveal">
				<p class="eyebrow">Build Compliance Intelligence</p>
				<h2 style="margin-bottom:16px">Turn compliance data into a strategic advantage.</h2>
				<p class="lead" style="margin-bottom:24px">AI-powered knowledge, automation and decision support &mdash; built on your regulatory and technical data.</p>
				<div class="buildlist">
					<?php
					$items = array(
						'Compliance Knowledge Graphs',
						'Regulatory Intelligence Platforms',
						'AI Compliance Agents',
						'Document Intelligence',
						'Predictive Risk Monitoring',
						'Automated Decision Support',
					);
					foreach ( $items as $i ) : ?>
						<div class="item">
							<svg class="tick" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
							<span><?php echo esc_html( $i ); ?></span>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="diagram reveal" aria-hidden="true">
				<!-- Enterprise integration: SAP/ERP/PLM/MES/Docs -> ALPHATEC AI -> outputs -->
				<svg viewBox="0 0 360 288" role="img" aria-label="Enterprise systems feed ALPHATEC AI, producing recommendations, predictions and compliance intelligence">
					<g class="node-label dim" text-anchor="middle">
						<rect x="20" y="18" width="70" height="26" rx="6" class="node-box"/><text x="55" y="35">SAP</text>
						<rect x="20" y="52" width="70" height="26" rx="6" class="node-box"/><text x="55" y="69">ERP</text>
						<rect x="20" y="86" width="70" height="26" rx="6" class="node-box"/><text x="55" y="103">PLM</text>
						<rect x="20" y="120" width="70" height="26" rx="6" class="node-box"/><text x="55" y="137">MES</text>
						<rect x="20" y="154" width="70" height="26" rx="6" class="node-box"/><text x="55" y="171">Docs</text>
					</g>
					<!-- sources fan into a manifold bus, then one clean line into the AI core -->
					<path class="flow-line animated" d="M90 31 H118"/>
					<path class="flow-line animated" d="M90 65 H118"/>
					<path class="flow-line animated" d="M90 99 H118"/>
					<path class="flow-line animated" d="M90 133 H118"/>
					<path class="flow-line animated" d="M90 167 H118"/>
					<path class="flow-line animated" d="M118 31 V167"/>
					<path class="flow-line animated" d="M118 100 H150"/>
					<rect x="150" y="76" width="182" height="48" rx="10" fill="color-mix(in srgb, var(--red) 12%, var(--panel-2))" stroke="var(--red)" stroke-width="1.5"/>
					<circle cx="176" cy="100" r="6" fill="var(--red)" class="node-pulse"/>
					<text x="250" y="105" text-anchor="middle" class="node-label">ALPHATEC AI</text>
					<path class="flow-line animated" d="M241 124 V148"/>
					<g class="node-label" text-anchor="middle">
						<rect x="150" y="148" width="182" height="30" rx="7" class="node-box"/><text x="241" y="168">Recommendations</text>
						<rect x="150" y="192" width="182" height="30" rx="7" class="node-box"/><text x="241" y="212">Predictions</text>
						<rect x="150" y="236" width="182" height="30" rx="7" class="node-box" stroke="var(--cyan)"/><text x="241" y="256" style="fill:var(--ink)">Compliance Intelligence</text>
					</g>
					<path class="flow-line animated" d="M241 178 V192"/>
					<path class="flow-line animated" d="M241 222 V236"/>
				</svg>
			</div>
		</div>
	</div>
</section>

<!-- AI BUILT AROUND YOUR BUSINESS -->
<section class="band">
	<div class="wrap">
		<div class="sec-head reveal">
			<p class="eyebrow">AI Built Around Your Business</p>
			<h2>Every organization has unique processes, systems and challenges.</h2>
			<p>We develop AI solutions tailored to your environment.</p>
		</div>
		<div class="grid-2 reveal">
			<div class="card"><h3>AI Agents</h3><p>Digital specialists that automate repetitive tasks, analyze information and support decision-making.</p></div>
			<div class="card"><h3>Knowledge Graphs</h3><p>Connect products, documents, regulations, standards and data into a single intelligence layer.</p></div>
			<div class="card"><h3>Intelligent Automation</h3><p>Reduce manual work through AI-powered workflows and process orchestration.</p></div>
			<div class="card"><h3>Enterprise Integration</h3><p>Connect SAP, ERP, PLM, DMS and other business systems to unlock hidden value.</p></div>
		</div>
	</div>
</section>

<!-- WHAT WE BUILD -->
<section>
	<div class="wrap">
		<div class="sec-head reveal"><p class="eyebrow">What We Build</p><h2>Production-ready AI, not experiments.</h2></div>
		<div class="grid-3 reveal">
			<div class="card"><h3>Compliance Intelligence Platforms</h3><p>Create a single source of truth for regulations, certifications and approvals.</p></div>
			<div class="card"><h3>AI-Powered Document Management</h3><p>Extract, classify and manage information automatically.</p></div>
			<div class="card"><h3>Predictive Analytics</h3><p>Identify risks, delays and opportunities before they impact operations.</p></div>
			<div class="card"><h3>AI Search &amp; Knowledge Assistants</h3><p>Enable employees to access critical information instantly.</p></div>
			<div class="card"><h3>Process Automation</h3><p>Automate complex workflows across departments and systems.</p></div>
			<div class="card accent-cyan"><h3>AI That Solves Real Business Problems.</h3><p>No experimentation. No isolated pilots. No disconnected tools &mdash; production-ready AI that creates measurable operational impact.</p></div>
		</div>
	</div>
</section>

<!-- STRATEGY CTA -->
<section id="strategy" class="pricing-cta band">
	<div class="wrap">
		<div class="box reveal" style="background:var(--bg-2)">
			<p class="eyebrow center">Turn Data Into Decisions.</p>
			<h2 style="margin:8px auto 16px; max-width:24ch">Ready to Build Intelligence?</h2>
			<p style="max-width:56ch; margin:0 auto 28px">Partner with ALPHATEC to create AI-powered systems that improve efficiency, increase transparency and accelerate business performance.</p>
			<div class="hero-cta" style="justify-content:center">
				<?php alphatec_btn( 'Book a Session', '#session', 'primary' ); ?>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>

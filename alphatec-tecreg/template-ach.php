<?php
/**
 * Template Name: ACH — Compliance Hub
 * Description: ALPHA Compliance Hub platform page with Product List / Certify / Predictive Management sections.
 *
 * @package alphatec
 */
get_header();
?>

<!-- HERO -->
<header class="page-hero">
	<div class="wrap">
		<p class="eyebrow">ALPHA Compliance Hub</p>
		<h1>One Platform.<br>Every Compliance Workflow.</h1>
		<p class="lead">Manage global technical and regulatory compliance from a single source of truth. ACH connects engineering, regulatory intelligence, technical documentation, certification, market access and re-certification into one AI-powered platform.</p>
		<div class="hero-cta">
			<?php
			alphatec_btn( 'Request Demo', '#demo', 'primary' );
			alphatec_btn( 'Talk to an ACH Expert', '#demo', 'ghost' );
			?>
		</div>
	</div>
</header>

<!-- LIFECYCLE STRIP -->
<section class="band" style="padding:64px 0">
	<div class="wrap">
		<div class="split">
			<div class="reveal">
				<p class="eyebrow">From Engineering to Market Readiness</p>
				<h2 style="margin-bottom:16px">Compliance starts at product planning &mdash; not at the certification gate.</h2>
				<p class="lead">A unified compliance intelligence layer spans the full product lifecycle, so requirements are met by design.</p>
			</div>
			<div class="flow reveal">
				<div class="flow-rail"><div class="pulse"></div></div>
				<div class="flow-step hot"><div class="flow-node"></div><div><div class="lbl">Product Planning</div></div></div>
				<div class="flow-step"><div class="flow-node"></div><div><div class="lbl">Engineering &amp; Design Reviews</div></div></div>
				<div class="flow-step"><div class="flow-node"></div><div><div class="lbl">Testing</div></div></div>
				<div class="flow-step hot"><div class="flow-node"></div><div><div class="lbl">Certification</div></div></div>
				<div class="flow-step"><div class="flow-node"></div><div><div class="lbl">Market Access</div></div></div>
				<div class="flow-step hot"><div class="flow-node"></div><div><div class="lbl">Continuous Compliance &amp; Re-certification</div></div></div>
			</div>
		</div>
	</div>
</section>

<!-- PRODUCT MODULES (detailed) -->
<section>
	<div class="wrap">
		<div class="sec-head reveal">
			<p class="eyebrow">The Platform</p>
			<h2>Three modules. One compliance operating system.</h2>
		</div>

		<!-- PRODUCT LIST -->
		<div class="feature reveal" id="product-list">
			<div>
				<span class="tag">Product List</span>
				<h3>A synchronized portfolio of everything you place on the market.</h3>
				<p>Maintain products, technical files, approvals and compliance documentation in one connected registry &mdash; always current, always audit-ready.</p>
				<ul>
					<li>Live product &amp; assembly hierarchy with HS-code classification</li>
					<li>Technical files and evidence linked to every product</li>
					<li>Approval status and certificate validity at a glance</li>
					<li>Applied standards rolled up automatically by market</li>
				</ul>
			</div>
			<div class="feature-media diagram" aria-hidden="true">
				<!-- Product lifecycle intelligence: product node linked to files/approvals/standards -->
				<svg viewBox="0 0 400 260" role="img" aria-label="A product connected to technical files, approvals and standards">
					<path class="flow-line animated" d="M200 60 V110"/>
					<path class="flow-line animated" d="M200 110 H80 V150"/>
					<path class="flow-line animated" d="M200 110 V150"/>
					<path class="flow-line animated" d="M200 110 H320 V150"/>
					<rect x="140" y="24" width="120" height="40" rx="10" fill="url(#core)" stroke="var(--red)"/>
					<defs><radialGradient id="core" cx="50%" cy="50%" r="60%"><stop offset="0%" stop-color="var(--red-soft)"/><stop offset="100%" stop-color="var(--red)"/></radialGradient></defs>
					<text x="200" y="49" text-anchor="middle" fill="#fff" class="node-label" style="fill:#fff">Product</text>
					<rect x="24" y="152" width="112" height="44" rx="8" class="node-box"/><text x="80" y="179" text-anchor="middle" class="node-label dim">Technical File</text>
					<rect x="144" y="152" width="112" height="44" rx="8" class="node-box"/><text x="200" y="179" text-anchor="middle" class="node-label dim">Approvals</text>
					<rect x="264" y="152" width="112" height="44" rx="8" class="node-box"/><text x="320" y="179" text-anchor="middle" class="node-label dim">Standards</text>
					<circle cx="200" cy="110" r="5" fill="var(--cyan)" class="node-pulse"/>
				</svg>
			</div>
		</div>

		<!-- CERTIFY -->
		<div class="feature reveal" id="certify">
			<div>
				<span class="tag">Certify</span>
				<h3>Drive certification projects faster, with the intelligence built in.</h3>
				<p>Automated workflows, regulatory intelligence and document management move projects from kickoff to approval &mdash; with every requirement, standard and piece of evidence traceable.</p>
				<ul>
					<li>Guided certification workflows and stage libraries</li>
					<li>Requirement &harr; standard &harr; evidence traceability</li>
					<li>Regulatory intelligence surfaced in-context</li>
					<li>Technical-file export for authorities and audits</li>
				</ul>
			</div>
			<div class="feature-media diagram" aria-hidden="true">
				<!-- Regulatory intelligence map: regulation -> product/test/cert/audit -> engineering -->
				<svg viewBox="0 0 400 260" role="img" aria-label="Regulation mapped to product, test, certificate and audit, grounded in engineering">
					<text x="200" y="30" text-anchor="middle" class="node-label">Regulation</text>
					<circle cx="200" cy="52" r="8" fill="var(--red)" class="node-pulse"/>
					<path class="flow-line animated" d="M200 60 V96"/>
					<path class="flow-line" d="M60 120 H340"/>
					<path class="flow-line animated" d="M200 96 H60 V120"/>
					<path class="flow-line animated" d="M200 96 V120"/>
					<path class="flow-line animated" d="M200 96 H340 V120"/>
					<g>
						<circle cx="60" cy="120" r="7" class="node-box"/><text x="60" y="146" text-anchor="middle" class="node-label dim">Product</text>
						<circle cx="153" cy="120" r="7" class="node-box"/><text x="153" y="146" text-anchor="middle" class="node-label dim">Test</text>
						<circle cx="247" cy="120" r="7" class="node-box"/><text x="247" y="146" text-anchor="middle" class="node-label dim">Cert.</text>
						<circle cx="340" cy="120" r="7" class="node-box"/><text x="340" y="146" text-anchor="middle" class="node-label dim">Audit</text>
					</g>
					<path class="flow-line animated" d="M60 128 Q200 200 200 210"/>
					<path class="flow-line animated" d="M340 128 Q200 200 200 210"/>
					<circle cx="200" cy="216" r="8" fill="var(--cyan)" class="node-pulse"/>
					<text x="200" y="244" text-anchor="middle" class="node-label">Engineering</text>
				</svg>
			</div>
		</div>

		<!-- PREDICTIVE -->
		<div class="feature reveal" id="predictive">
			<div>
				<span class="tag">Predictive Management</span>
				<h3>See compliance risk before it becomes a business issue.</h3>
				<p>Monitor deadlines, certificate validity, regulatory changes and compliance risks across the portfolio &mdash; and act on what's coming, not just what's overdue.</p>
				<ul>
					<li>Certificate-expiry and deadline forecasting</li>
					<li>Regulatory-change alerts scoped to your products</li>
					<li>Portfolio compliance scoring and risk heatmaps</li>
					<li>Predictive alerts with configurable thresholds</li>
				</ul>
			</div>
			<div class="feature-media diagram" aria-hidden="true">
				<!-- Predictive compliance dashboard: bars + a risk line -->
				<svg viewBox="0 0 400 240" role="img" aria-label="Predictive compliance dashboard with trend and risk threshold">
					<line x1="40" y1="40" x2="40" y2="190" class="flow-line"/>
					<line x1="40" y1="190" x2="380" y2="190" class="flow-line"/>
					<g fill="var(--line-2)">
						<rect x="70" y="150" width="26" height="40" rx="3"/>
						<rect x="120" y="120" width="26" height="70" rx="3"/>
						<rect x="170" y="135" width="26" height="55" rx="3"/>
						<rect x="220" y="95" width="26" height="95" rx="3"/>
						<rect x="270" y="70" width="26" height="120" rx="3" fill="var(--red)"/>
						<rect x="320" y="110" width="26" height="80" rx="3"/>
					</g>
					<path class="flow-line animated" d="M50 160 L83 150 L133 128 L183 138 L233 105 L283 78 L333 118" style="stroke:var(--cyan)"/>
					<line x1="40" y1="88" x2="380" y2="88" stroke="var(--red)" stroke-width="1" stroke-dasharray="4 4" opacity="0.6"/>
					<text x="374" y="82" text-anchor="end" class="node-label dim" style="fill:var(--red)">risk threshold</text>
				</svg>
			</div>
		</div>
	</div>
</section>

<!-- COMPLIANCE VISIBLE -->
<section class="band" style="padding:80px 0">
	<div class="wrap">
		<div class="sec-head reveal center"><p class="eyebrow center">Compliance Visible</p><h2>Your whole portfolio, in one live view.</h2></div>
		<div class="dash reveal">
			<div class="dash-bar"><span>Portfolio Overview</span><span class="live">Live</span></div>
			<div class="stats">
				<div class="stat"><div class="v accent" data-count="97.8" data-suffix="%">0</div><div class="l">Portfolio Compliance</div></div>
				<div class="stat"><div class="v" data-count="24">0</div><div class="l">Certificates Expiring</div></div>
				<div class="stat"><div class="v" data-count="4">0</div><div class="l">Regulatory Changes</div></div>
				<div class="stat"><div class="v" data-count="1283">0</div><div class="l">Products Managed</div></div>
			</div>
		</div>
	</div>
</section>

<!-- CTA -->
<section class="pricing-cta">
	<div class="wrap">
		<div class="box reveal">
			<p class="eyebrow center">Get started</p>
			<h2 style="margin:8px auto 16px; max-width:22ch">Experience the AI Operating System for compliance in action.</h2>
			<p style="max-width:52ch; margin:0 auto 28px">See how ACH transforms regulations, standards and documentation into actionable intelligence.</p>
			<div class="hero-cta" style="justify-content:center">
				<?php alphatec_btn( 'Request Demo', '#demo', 'primary' ); ?>
				<?php alphatec_btn( 'View Pricing', home_url( '/pricing/' ), 'ghost' ); ?>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
